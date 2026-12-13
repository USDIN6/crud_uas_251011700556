<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model pesanan / permintaan penawaran produk audio pelanggan.
 */
class Order extends Model
{
    public const STATUS_OPTIONS = ['Pending', 'Confirmed', 'Shipped', 'Completed', 'Cancelled'];

    protected $fillable = [
        'order_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'notes',
        'items',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'total_amount' => 'integer',
        ];
    }

    public function formattedTotal(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Confirmed', 'Completed' => 'badge-soft-success',
            'Pending', 'Shipped' => 'badge-soft-warning',
            'Cancelled' => 'badge-soft-danger',
            default => 'badge-soft-accent',
        };
    }
}
