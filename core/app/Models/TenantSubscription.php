<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantSubscription extends Model
{
    protected $connection = 'mysql'; // Always use central database

    protected $fillable = [
        'tenant_id',
        'subscription_plan_id',
        'status',
        'started_at',
        'expires_at',
        'price_paid',
        'plan_features',
    ];

    protected $casts = [
        'started_at' => 'date',
        'expires_at' => 'date',
        'plan_features' => 'array',
        'price_paid' => 'decimal:2'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isActive()
    {
        return $this->status === 'active' && $this->expires_at >= now();
    }
}