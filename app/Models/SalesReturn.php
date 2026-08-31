<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'return_date',
        'total_return_amount',
        'refund_method',
        'note',
        'created_by'
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id', 'id');
    }

    public function return_details()
    {
        return $this->hasMany(SalesReturnDetail::class, 'sales_return_id', 'id');
    }
}
