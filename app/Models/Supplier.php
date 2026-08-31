<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory, \App\Models\Traits\HasBranch;

    protected $table = 'suppliers';

    protected $fillable = [
        'supplier_name',
        'supplier_telephone',
        'supplier_address',
        'due_balance'
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'supplier_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(SupplierPayment::class, 'supplier_id', 'id');
    }

    public function purchaseReturns()
    {
        return $this->hasMany(PurchaseReturn::class, 'supplier_id', 'id');
    }
}
