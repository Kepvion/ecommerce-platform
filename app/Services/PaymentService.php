<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Exception;

class PaymentService
{
    protected string $keyId;
    protected string $keySecret;
    protected string $currency;

    public function __construct()
    {
        $this->keyId = Setting::get('razorpay_key_id', config('services.razorpay.key_id', env('RAZORPAY_KEY_ID', 'rzp_test_YourKeyId')));
        $this->keySecret = Setting::get('razorpay_key_secret', config('services.razorpay.key_secret', env('RAZORPAY_KEY_SECRET', 'YourKeySecret')));
        $this->currency = Setting::get('currency_code', 'INR');
    }

    public function getKeyId(): string
    {
        return $this->keyId;
    }

    public function createRazorpayOrder(Order $order): array
    {
        $amountInPaise = (int) round($order->total_amount * 100);

        try {
            if (class_exists(Api::class) && !empty($this->keyId) && !empty($this->keySecret) && !str_contains($this->keyId, 'YourKeyId')) {
                $api = new Api($this->keyId, $this->keySecret);
                $razorpayOrder = $api->order->create([
                    'receipt' => $order->order_number,
                    'amount' => $amountInPaise,
                    'currency' => $this->currency,
                    'notes' => [
                        'order_id' => $order->id,
                        'customer_name' => $order->user->name,
                    ],
                ]);

                $razorpayOrderId = $razorpayOrder['id'];
            } else {
                // Mock/test order ID for local sandbox when real credentials are placeholder
                $razorpayOrderId = 'order_mock_' . uniqid() . '_' . $order->id;
            }

            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => 'razorpay',
                    'razorpay_order_id' => $razorpayOrderId,
                    'amount' => $order->total_amount,
                    'currency' => $this->currency,
                    'status' => 'pending',
                ]
            );

            return [
                'success' => true,
                'razorpay_order_id' => $razorpayOrderId,
                'amount' => $amountInPaise,
                'currency' => $this->currency,
                'key_id' => $this->keyId,
            ];
        } catch (Exception $e) {
            Log::error('Razorpay order creation failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Could not initialize payment gateway: ' . $e->getMessage(),
            ];
        }
    }

    public function verifyPaymentSignature(string $razorpayOrderId, string $razorpayPaymentId, string $razorpaySignature, ?Order $order = null): bool
    {
        if ($order) {
            $payment = $order->payment;
            if (!$payment || empty($payment->razorpay_order_id) || !hash_equals((string) $payment->razorpay_order_id, $razorpayOrderId)) {
                return false;
            }
        }

        $isSandboxPlaceholder = str_contains($this->keyId, 'YourTestKeyId') || str_contains($this->keyId, 'YourKeyId');
        if (str_starts_with($razorpayOrderId, 'order_mock_')) {
            return app()->environment('local', 'testing') && $isSandboxPlaceholder;
        }

        if ($razorpaySignature === '') {
            return false;
        }

        try {
            $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $this->keySecret);
            return hash_equals($expectedSignature, $razorpaySignature);
        } catch (Exception $e) {
            Log::error('Signature verification error: ' . $e->getMessage());
            return false;
        }
    }

    public function markPaymentSuccessful(Order $order, string $paymentId, ?string $signature = null, ?array $payload = null): Payment
    {
        $payment = Payment::where('order_id', $order->id)->first();
        if (!$payment) {
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->payment_method = 'razorpay';
            $payment->amount = $order->total_amount;
            $payment->currency = $this->currency;
        }

        $payment->razorpay_payment_id = $paymentId;
        $payment->razorpay_signature = $signature;
        $payment->status = 'paid';
        $payment->response_payload = $payload;
        $payment->save();

        $order->payment_status = 'paid';
        $order->status = 'confirmed';
        $order->save();

        return $payment;
    }

    public function markPaymentFailed(Order $order, ?string $reason = null): void
    {
        $payment = Payment::where('order_id', $order->id)->first();
        if ($payment) {
            $payment->status = 'failed';
            $payment->response_payload = ['failure_reason' => $reason];
            $payment->save();
        }

        $order->payment_status = 'failed';
        $order->save();
    }
}
