<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'discount_value',
        'buy_x',
        'get_y',
        'target_type',
        'target_id',
        'customer_group_id',
        'start_date',
        'end_date',
        'status',
    ];

    public function customerGroup()
    {
        return $this->belongsTo(CustomerGroup::class, 'customer_group_id');
    }

    public function targetProduct()
    {
        return $this->belongsTo(Product::class, 'target_id');
    }

    public function targetCategory()
    {
        return $this->belongsTo(Category::class, 'target_id');
    }
}
