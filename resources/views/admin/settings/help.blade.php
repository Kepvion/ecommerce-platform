@extends('layouts.admin')

@section('title', 'Help & Handover Guide')
@section('page-title', 'System Documentation & Client Handover Guide')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl p-8 border border-slate-200/80 shadow-sm space-y-6 text-xs leading-relaxed text-slate-700">

    <div>
        <h2 class="text-base font-black text-slate-900 uppercase tracking-tight">Full-Stack E-Commerce System Handover Guide</h2>
        <p class="text-slate-500 mt-1">Standard operating procedures for store administrators and developers.</p>
    </div>

    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
        <h3 class="font-bold text-emerald-900 mb-1">Razorpay Live Deployment Checklist</h3>
        <ul class="list-disc list-inside space-y-1 text-emerald-800">
            <li>Generate API Keys in the Razorpay Dashboard (Settings &gt; API Keys).</li>
            <li>Paste the <span class="font-mono font-bold">Key ID</span> and <span class="font-mono font-bold">Key Secret</span> in Admin &gt; Settings &gt; Payment.</li>
            <li>Switch Gateway Environment Mode from <span class="font-bold">Test</span> to <span class="font-bold">Live</span>.</li>
            <li>Set up Webhook URL: <span class="font-mono text-emerald-950 font-bold">{{ url('/checkout/razorpay-webhook') }}</span> for signature events.</li>
        </ul>
    </div>

    <div>
        <h3 class="font-bold text-slate-900 uppercase tracking-wider text-xs mb-2">Automated Inventory Management</h3>
        <p>When customer checkout is verified via Razorpay or Cash on Delivery, product units are deducted in an ACID database transaction. If an order is marked <span class="font-bold text-rose-600">Cancelled</span> by the admin, the inventory service automatically restores the stock.</p>
    </div>

    <div>
        <h3 class="font-bold text-slate-900 uppercase tracking-wider text-xs mb-2">Product Migration Engine</h3>
        <p>The Migration screen supports automated web scraping and bulk CSV imports. The system enforces memory guards and batch chunking (10 to 50 items per job) to ensure zero timeouts.</p>
    </div>

</div>
@endsection
