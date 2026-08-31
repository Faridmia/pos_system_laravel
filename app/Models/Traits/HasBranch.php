<?php

namespace App\Models\Traits;

use App\Models\Scopes\BranchScope;
use Illuminate\Support\Facades\Auth;

trait HasBranch
{
    /**
     * Boot the trait.
     */
    protected static function bootHasBranch()
    {
        // Add the global scope
        static::addGlobalScope(new BranchScope);

        // Auto-assign branch_id on creation if the user is logged in
        static::creating(function ($model) {
            if (Auth::check() && Auth::user()->branch_id !== null && empty($model->branch_id)) {
                $model->branch_id = Auth::user()->branch_id;
            }
        });
    }

    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class, 'branch_id');
    }
}
