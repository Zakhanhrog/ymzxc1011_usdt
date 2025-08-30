<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'merchant_id',
        'usdt_amount',
        'vnd_amount',
        'rate',
        'network',
        'wallet_address',
        'receipt_image',
        'status',
        'admin_note',
        'approved_at',
        'approved_by'
    ];

    protected $casts = [
        'usdt_amount' => 'decimal:8',
        'vnd_amount' => 'decimal:2',
        'rate' => 'decimal:2',
        'approved_at' => 'datetime'
    ];

    // Relationship với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relationship với Merchant
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    // Relationship với Admin (người duyệt)
    public function approvedBy()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    // Scope để lọc theo status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Phương thức để tạo order number
    public static function generateOrderNumber()
    {
        return 'SELL' . time() . str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
    }

    // Phương thức để lấy trạng thái dạng badge
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'pending':
                return '<span class="badge bg-warning">Chờ duyệt</span>';
            case 'approved':
                return '<span class="badge bg-success">Đã duyệt</span>';
            case 'rejected':
                return '<span class="badge bg-danger">Từ chối</span>';
            default:
                return '<span class="badge bg-secondary">Không xác định</span>';
        }
    }
    
    // Phương thức để lấy trạng thái dạng badge (method call)
    public function statusBadge()
    {
        return $this->getStatusBadgeAttribute();
    }
}