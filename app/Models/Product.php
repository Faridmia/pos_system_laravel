<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, \App\Models\Traits\HasBranch;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'unit_id',
        'brand_id',
        'product_code',
        'sku',
        'name_product',
        'purchase_price',
        'selling_price',
        'discount',
        'stock',
        'min_stock',
        'image'
    ];

    public function stock_movements()
    {
        return $this->hasMany(StockMovement::class, 'product_id', 'id');
    }

    public function batches()
    {
        return $this->hasMany(ProductBatch::class, 'product_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function variations()
    {
        return $this->hasMany(ProductVariation::class, 'product_id', 'id');
    }

    public function getImageUrl()
    {
        if (!empty($this->image) && file_exists(public_path('upload/product/'.$this->image))) {
            return url('upload/product/'.$this->image);
        } else {
            return url('upload/no_image.png');
        }
    }
}
