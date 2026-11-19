<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('orders');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(int $id)
    {
        $customer = User::with(['addresses', 'orders.items', 'reviews.product'])->findOrFail($id);
        $totalSpent = $customer->orders()->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])->sum('total_amount');

        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }

    public function toggleStatus(int $id)
    {
        $customer = User::findOrFail($id);
        $customer->is_active = !$customer->is_active;
        $customer->save();

        AuditLog::record('toggle_status', 'customer', $customer->id, ['active' => $customer->is_active]);

        return back()->with('success', "Customer account " . ($customer->is_active ? 'enabled' : 'disabled'));
    }
}
