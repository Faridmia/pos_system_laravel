<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory, \App\Models\Traits\HasBranch;

    protected $table = 'expenses';

    protected $fillable = [
        'description',
        'amount'
    ];

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', \Carbon\Carbon::today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', \Carbon\Carbon::now()->month)
                     ->whereYear('created_at', \Carbon\Carbon::now()->year);
    }
}
