<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\CouponUsage;
use App\Services\CartService;
use App\Services\PaymentService;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected PaymentService $paymentService,
        protected InventoryService $inventoryService
    ) {}

    public function index()
    {
        $cart = $this->cartService->getSummary();
        if (empty($cart['items'])) {
            return redirect()->route('cart.index')->with('warning', 'Your shopping cart is empty.');
        }

        $user = Auth::user();
        $addresses = $user ? $user->addresses : collect();
        $razorpayKeyId = $this->paymentService->getKeyId();

        return view('frontend.checkout.index', compact('cart', 'user', 'addresses', 'razorpayKeyId'));
    }

    public function process(Request $request)
    {
        $cart = $this->cartService->getSummary();
        if (empty($cart['items'])) {
            return redirect()->route('cart.index')->with('error', 'Your shopping cart is empty.');
        }

        $request->validate([
            'payment_method' => 'required|in:razorpay,cod',
            'address_id' => 'nullable|integer|exists:addresses,id',
            // Or new address:
            'full_name' => 'required_without:address_id|nullable|string|max:255',
            'phone' => 'required_without:address_id|nullable|string|max:20',
            'address_line1' => 'required_without:address_id|nullable|string|max:255',
            'city' => 'required_without:address_id|nullable|string|max:100',
            'state' => 'required_without:address_id|nullable|string|max:100',
            'postal_code' => 'required_without:address_id|nullable|string|max:20',
            'country' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        // Resolve shipping address
        if ($request->filled('address_id')) {
            $address = Address::where('user_id', $user->id)->findOrFail($request->input('address_id'));
            $shippingData = [
                'full_name' => $address->full_name,
                'phone' => $address->phone,
                'address_line1' => $address->address_line1,
                'address_line2' => $address->address_line2,
                'city' => $address->city,
                'state' => $address->state,
                'postal_code' => $address->postal_code,
                'country' => $address->country,
            ];
        } else {
            $shippingData = [
                'full_name' => $request->input('full_name'),
                'phone' => $request->input('phone'),
                'address_line1' => $request->input('address_line1'),
                'address_line2' => $request->input('address_line2'),
                'city' => $request->input('city'),
                'state' => $request->input('state'),
                'postal_code' => $request->input('postal_code'),
                'country' => $request->input('country', 'India'),
            ];

            // Save to address book if requested or first address
            if ($request->boolean('save_address') || $user->addresses()->count() === 0) {
                $user->addresses()->create(array_merge($shippingData, [
                    'is_default' => $user->addresses()->count() === 0,
                ]));
            }
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(4)) . '-' . rand(1000, 9999),
                'user_id' => $user->id,
                'status' => 'pending',
                'payment_method' => $request->input('payment_method'),
                'payment_status' => 'pending',
                'subtotal' => $cart['subtotal'],
                'discount_amount' => $cart['discount'],
                'shipping_fee' => $cart['shipping'],
                'total_amount' => $cart['total'],
                'coupon_code' => $cart['coupon'] ? $cart['coupon']['code'] : null,
                'shipping_address' => $shippingData,
                'notes' => $request->input('notes'),
            ]);

            foreach ($cart['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'product_name' => $item['name'],
                    'variant_details' => $item['variant_details'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // Record coupon usage
            if (!empty($cart['coupon'])) {
                CouponUsage::create([
                    'coupon_id' => $cart['coupon']['id'],
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'discount_amount' => $cart['discount'],
                ]);
            }

            // Deduct stock for the order
            $this->inventoryService->deductStockForOrder($order);

            DB::commit();

            // Clear cart
            $this->cartService->clear();

            // If payment method is Cash on Delivery
            if ($order->payment_method === 'cod') {
                $order->status = 'confirmed';
                $order->save();
                return redirect()->route('checkout.success', $order->order_number)
                    ->with('success', 'Your order has been placed successfully via Cash on Delivery!');
            }

            // If payment method is Razorpay, redirect to Razorpay payment processing view
            $razorpayData = $this->paymentService->createRazorpayOrder($order);
            if (!$razorpayData['success']) {
                return redirect()->route('checkout.index')->with('error', $razorpayData['message']);
            }

            return view('frontend.checkout.razorpay', [
                'order' => $order,
                'razorpayData' => $razorpayData,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to place order: ' . $e->getMessage())->withInput();
        }
    }

    public function razorpayVerify(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'nullable|string',
        ]);

        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $request->input('order_number'))
            ->with('payment')
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => true,
                'redirect_url' => route('checkout.success', $order->order_number),
            ]);
        }

        $valid = $this->paymentService->verifyPaymentSignature(
            $request->input('razorpay_order_id'),
            $request->input('razorpay_payment_id'),
            (string) $request->input('razorpay_signature', ''),
            $order
        );

        if ($valid) {
            $this->paymentService->markPaymentSuccessful(
                $order,
                $request->input('razorpay_payment_id'),
                $request->input('razorpay_signature'),
                $request->all()
            );

            return response()->json([
                'success' => true,
                'redirect_url' => route('checkout.success', $order->order_number),
            ]);
        }

        $this->paymentService->markPaymentFailed($order, 'Signature mismatch / Invalid signature');
        return response()->json([
            'success' => false,
            'message' => 'Payment verification failed.',
        ], 400);
    }

    public function success(string $orderNumber)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $orderNumber)
            ->with(['items.product.primaryImage', 'payment'])
            ->firstOrFail();

        return view('frontend.checkout.success', compact('order'));
    }
}