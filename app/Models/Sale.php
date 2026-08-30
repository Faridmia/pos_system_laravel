<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'member_id',
        'total_item',
        'total_price',
        'discount',
        'accepted',
        'user_id'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sale_details()
    {
        return $this->hasMany(SaleDetail::class, 'sales_id', 'id');
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', \Carbon\Carbon::today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', \Carbon\Carbon::now()->month)
                     ->whereYear('created_at', \Carbon\Carbon::now()->year);
    }
}
