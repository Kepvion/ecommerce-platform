@extends('layouts.app')

@section('title', 'Track Order - ' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12 space-y-8">
    <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-xl space-y-8">
        
        <div class="flex flex-col sm:flex-row justify-between sm:items-center pb-4 border-b border-slate-100 gap-2">
            <div>
                <a href="{{ route('customer.orders.details', $order->order_number) }}" class="text-xs font-semibold text-primary-600 hover:underline">&larr; Back to Order Details</a>
                <h1 class="text-2xl font-black text-slate-900 mt-1">Live Shipment Status</h1>
                <p class="text-xs text-slate-400">Order #{{ $order->order_number }} &bull; Placed on {{ $order->created_at->format('M d, Y') }}</p>
            </div>
            <span class="px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wide border {{ $order->status_badge }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <!-- Tracking Timeline Graphic -->
        @php
            $stages = [
                'pending' => ['title' => 'Order Placed', 'desc' => 'Order details received and queued.'],
                'confirmed' => ['title' => 'Order Confirmed', 'desc' => 'Payment verified and confirmed.'],
                'processing' => ['title' => 'Processing & Packed', 'desc' => 'Package packed at our warehouse.'],
                'shipped' => ['title' => 'Shipped', 'desc' => 'Package handed over to courier partner.'],
                'delivered' => ['title' => 'Delivered', 'desc' => 'Delivered safely to destination.'],
            ];
            $statusOrder = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
            $currentIndex = array_search($order->status, $statusOrder);
            if ($order->status === 'cancelled') {
                $currentIndex = -1;
            }
        @endphp

        @if($order->status === 'cancelled')
            <div class="p-6 bg-rose-50 border border-rose-200 rounded-2xl text-center text-rose-800 space-y-2">
                <i class="fa-solid fa-ban text-3xl text-rose-600"></i>
                <h3 class="font-extrabold text-base">This Order Has Been Cancelled</h3>
                <p class="text-xs text-rose-600">If you have any questions or require a refund update, please contact our support team.</p>
            </div>
        @else
            <div class="relative py-4">
                <div class="space-y-8 relative before:absolute before:inset-0 before:left-5 before:w-0.5 before:bg-slate-200">
                    @foreach($statusOrder as $idx => $step)
                        @php
                            $isDone = $currentIndex !== false && $currentIndex >= $idx;
                            $isCurrent = $order->status === $step;
                        @endphp
                        <div class="relative flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs shadow transition-all duration-300 z-10 
                                        {{ $isDone ? 'bg-emerald-600 text-white ring-4 ring-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                                @if($isDone)
                                    <i class="fa-solid fa-check"></i>
                                @else
                                    {{ $idx + 1 }}
                                @endif
                            </div>
                            <div class="flex-1 pt-1.5">
                                <h4 class="text-sm font-black {{ $isDone ? 'text-slate-900' : 'text-slate-400' }}">
                                    {{ $stages[$step]['title'] }}
                                </h4>
                                <p class="text-xs {{ $isDone ? 'text-slate-600' : 'text-slate-400' }} mt-0.5 leading-relaxed">
                                    {{ $stages[$step]['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
