<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'username', 
        'avatar',
        'total_orders',
        'success_rate',
        'like_rate',
        'rate',
        'min_limit',
        'max_limit',
        'available_amount',
        'time_limit',
        'is_featured',
        'is_verified',
        'status'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_verified' => 'boolean',
        'status' => 'boolean',
        'success_rate' => 'decimal:2',
        'like_rate' => 'decimal:2',
        'rate' => 'decimal:8',
        'min_limit' => 'decimal:2',
        'max_limit' => 'decimal:2',
        'available_amount' => 'decimal:8'
    ];

    // Scope để lấy merchants đang hoạt động
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    // Scope để lấy merchants được quảng cáo
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope để lấy merchants đã xác minh
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    // Format số tiền VND
    public function getFormattedMinLimitAttribute()
    {
        return number_format($this->min_limit, 0, ',', '.') . ' VND';
    }

    public function getFormattedMaxLimitAttribute()
    {
        return number_format($this->max_limit, 0, ',', '.') . ' VND';
    }

    // Format số tiền USDT
    public function getFormattedAvailableAmountAttribute()
    {
        return number_format($this->available_amount, 2, '.', ',') . ' USDT';
    }

    // Format giới hạn giao dịch
    public function getFormattedLimitRangeAttribute()
    {
        return $this->formatted_min_limit . ' - ' . $this->formatted_max_limit;
    }
}
