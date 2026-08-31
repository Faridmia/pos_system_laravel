<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory, \App\Models\Traits\HasBranch;

    protected $table = 'members';

    protected $fillable = [
        'code_member',
        'name_member',
        'address',
        'telefone',
        'wallet_balance',
        'customer_group_id',
        'email',
        'credit_limit',
        'due_balance',
        'loyalty_points'
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class, 'member_id', 'id');
    }

    public function group()
    {
        return $this->belongsTo(CustomerGroup::class, 'customer_group_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(CustomerPayment::class, 'member_id', 'id');
    }
}
