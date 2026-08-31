<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory, \App\Models\Traits\HasBranch;

    protected $table = 'purchases';

    protected $fillable = [
        'type',
        'status',
        'supplier_id',
        'total_item',
        'price',
        'discount',
        'net_discount',
        'total_price',
        'paid_amount',
        'due_amount'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class, 'purchase_id', 'id');
    }

    public function purchaseReturns()
    {
        return $this->hasMany(PurchaseReturn::class, 'purchase_id', 'id');
    }

    public function supplierPayments()
    {
        return $this->hasMany(SupplierPayment::class, 'purchase_id', 'id');
    }
}
