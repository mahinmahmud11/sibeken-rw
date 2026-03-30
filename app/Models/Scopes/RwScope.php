<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class RwScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (!Auth::check()) return;
        
        $user = Auth::user();
        if ($user->isAdmin()) return;

        $rwId = $user->rw_id;
        if ($rwId && $model->getTable() !== 'rws') {
            $builder->where($model->getTable().'.rw_id', $rwId);
        }
    }
}
