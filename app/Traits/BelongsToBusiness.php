<?php

namespace App\Traits;

use App\Models\Business;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

trait BelongsToBusiness
{
    public static function bootBelongsToBusiness(): void
    {
        // Global scope to auto-filter queries by active business ID
        static::addGlobalScope('business_scope', function (Builder $builder) {
            if (Auth::check()) {
                $user = Auth::user();
                
                // Super admin can switch business via session
                if ($user->role === 'super_admin' && Session::has('active_business_id')) {
                    $activeBusinessId = Session::get('active_business_id');
                    if ($activeBusinessId !== 'ALL') {
                        $builder->where($builder->getModel()->getTable() . '.business_id', $activeBusinessId);
                    }
                } elseif ($user->business_id) {
                    $builder->where($builder->getModel()->getTable() . '.business_id', $user->business_id);
                }
            }
        });

        // Automatically set business_id on model creation
        static::creating(function (Model $model) {
            if (empty($model->business_id) && Auth::check()) {
                $user = Auth::user();
                $model->business_id = ($user->role === 'super_admin' && Session::has('active_business_id') && Session::get('active_business_id') !== 'ALL')
                    ? Session::get('active_business_id')
                    : ($user->business_id ?? 1);
            }
        });
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
