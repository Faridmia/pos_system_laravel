<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $fillable = [
        'sales_id',
        'product_id',
        'selling_price',
        'amount',
        'discount',
        'subtotal',
        'returned_quantity',
        'product_batch_id'
    ];

    public function productBatch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id', 'id');
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sales_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
