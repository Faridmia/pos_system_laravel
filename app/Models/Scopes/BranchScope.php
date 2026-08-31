<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class BranchScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (Auth::check()) {
            $user = Auth::user();
            // If user has a specific branch_id, restrict data to that branch.
            // If branch_id is null (e.g. Super Admin), they see all data.
            if ($user->branch_id !== null) {
                $builder->where($model->getTable() . '.branch_id', $user->branch_id);
            }
        }
    }
}
