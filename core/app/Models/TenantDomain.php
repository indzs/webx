<?php
namespace App\Models;

use Stancl\Tenancy\Database\Models\Domain as BaseDomain;

class TenantDomain extends BaseDomain
{
    protected $table = 'tenant_domains';
    
    protected $fillable = [
        'domain',
        'tenant_id',
        'type',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }
    public function getUrl()
    {
        return 'https://' . $this->domain;
    }
    public function isSubdomain(): bool
    {
        return $this->type === 'subdomain';
    }

    public function isCustomDomain(): bool
    {
        return $this->type === 'custom';
    }
}