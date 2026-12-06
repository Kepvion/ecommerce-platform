<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerAccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = $user->orders()->with('items.product.primaryImage')->take(5)->get();
        $orderCount = $user->orders()->count();
        $wishlistCount = $user->wishlists()->count();
        $defaultAddress = $user->addresses()->where('is_default', true)->first() ?: $user->addresses()->first();

        return view('frontend.customer.dashboard', compact('user', 'recentOrders', 'orderCount', 'wishlistCount', 'defaultAddress'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('frontend.customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function addresses()
    {
        $addresses = Auth::user()->addresses()->latest()->get();
        return view('frontend.customer.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'nullable|string|max:100',
            'type' => 'nullable|string',
            'is_default' => 'nullable|boolean',
        ]);

        $user = Auth::user();

        if ($request->boolean('is_default') || $user->addresses()->count() === 0) {
            $user->addresses()->update(['is_default' => false]);
            $validated['is_default'] = true;
        }

        $user->addresses()->create($validated);

        return back()->with('success', 'Address added successfully.');
    }

    public function updateAddress(Request $request, int $id)
    {
        $address = Auth::user()->addresses()->findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'nullable|string|max:100',
            'type' => 'nullable|string',
        ]);

        $address->update($validated);

        return back()->with('success', 'Address updated successfully.');
    }

    public function deleteAddress(int $id)
    {
        $address = Auth::user()->addresses()->findOrFail($id);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }

    public function setDefaultAddress(int $id)
    {
        $user = Auth::user();
        $address = $user->addresses()->findOrFail($id);
        $user->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default address set.');
    }

    public function orders()
    {
        $orders = Auth::user()->orders()->with(['items.product.primaryImage', 'payment'])->paginate(10);
        return view('frontend.customer.orders', compact('orders'));
    }

    public function orderDetails(string $orderNumber)
    {
        $order = Auth::user()->orders()
            ->where('order_number', $orderNumber)
            ->with(['items.product.primaryImage', 'payment'])
            ->firstOrFail();

        return view('frontend.customer.order-details', compact('order'));
    }

    public function orderTrack(string $orderNumber)
    {
        $order = Auth::user()->orders()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('frontend.customer.order-track', compact('order'));
    }

    public function invoice(string $orderNumber)
    {
        $order = Auth::user()->orders()
            ->where('order_number', $orderNumber)
            ->with(['items.product', 'payment', 'user'])
            ->firstOrFail();

        return view('admin.orders.invoice', compact('order'));
    }
}