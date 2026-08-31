<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerGroup extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'discount_percent'];

    public function members()
    {
        return $this->hasMany(Member::class, 'customer_group_id', 'id');
    }
}
