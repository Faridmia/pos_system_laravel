<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPointTransaction extends Model
{
    use HasFactory;

    protected $table = 'loyalty_point_transactions';

    protected $fillable = [
        'member_id',
        'points',
        'type',
        'reference_type',
        'reference_id',
        'expiry_date'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id');
    }
}
