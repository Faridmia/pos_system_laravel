<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReturnDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_return_id',
        'sale_detail_id',
        'product_id',
        'return_quantity',
        'unit_price',
        'return_subtotal'
    ];

    public function sales_return()
    {
        return $this->belongsTo(SalesReturn::class, 'sales_return_id', 'id');
    }

    public function sale_detail()
    {
        return $this->belongsTo(SaleDetail::class, 'sale_detail_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
