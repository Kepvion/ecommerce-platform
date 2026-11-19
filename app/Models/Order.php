<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'payment_method',
        'payment_status',
        'subtotal',
        'discount_amount',
        'shipping_fee',
        'total_amount',
        'coupon_code',
        'shipping_address',
        'courier_name',
        'tracking_number',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'shipping_address' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function couponUsage(): HasOne
    {
        return $this->hasOne(CouponUsage::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
            'confirmed' => 'bg-blue-100 text-blue-800 border-blue-300',
            'processing' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
            'shipped' => 'bg-purple-100 text-purple-800 border-purple-300',
            'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }

    public function getShippingNameAttribute(): string
    {
        return $this->shipping_address['full_name'] ?? $this->shipping_address['name'] ?? ($this->user->name ?? 'Customer');
    }

    public function getShippingEmailAttribute(): string
    {
        return $this->shipping_address['email'] ?? ($this->user->email ?? '');
    }

    public function getShippingPhoneAttribute(): string
    {
        return $this->shipping_address['phone'] ?? ($this->user->phone ?? '');
    }

    public function getShippingAddressLine1Attribute(): string
    {
        return $this->shipping_address['address_line1'] ?? '';
    }

    public function getShippingAddressLine2Attribute(): ?string
    {
        return $this->shipping_address['address_line2'] ?? null;
    }

    public function getShippingCityAttribute(): string
    {
        return $this->shipping_address['city'] ?? '';
    }

    public function getShippingStateAttribute(): string
    {
        return $this->shipping_address['state'] ?? '';
    }

    public function getShippingPostalCodeAttribute(): string
    {
        return $this->shipping_address['postal_code'] ?? '';
    }

    public function getShippingCountryAttribute(): string
    {
        return $this->shipping_address['country'] ?? 'India';
    }
}