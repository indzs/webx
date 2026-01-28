<?php
namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    protected $connection = 'mysql'; // Always use central database

    protected $fillable = ['id', 'data'];
    
    protected $casts = [
        'id' => 'string',
        'data' => 'array',
    ];
    
    // Custom method to save tenant data properly
    public static function createWithData($id, $data)
    {
        $tenant = new static();
        $tenant->id = $id;
        $tenant->save();
        
        // Update data using raw query
        \Illuminate\Support\Facades\DB::connection('mysql')
            ->table('tenants')
            ->where('id', $id)
            ->update(['data' => json_encode($data)]);
            
        return $tenant->fresh();
    }

    public function getDatabaseName(): string
    {
        $config = $this->getSetting('database_config', []);
        return $config['database'] ?? 'tenant_' . $this->id;
    }

    public function isActive(): bool
    {
        return $this->getSetting('status') === 'active';
    }

    public function getSetting(string $key, $default = null)
    {
        $rawData = \Illuminate\Support\Facades\DB::connection('mysql')
            ->table('tenants')
            ->where('id', $this->id)
            ->first();
            
        if (!$rawData || !$rawData->data) {
            return $default;
        }
        
        $data = json_decode($rawData->data, true) ?? [];
        return data_get($data, $key, $default);
    }

    public function setSetting(string $key, $value): void
    {
        $rawData = \Illuminate\Support\Facades\DB::connection('mysql')
            ->table('tenants')
            ->where('id', $this->id)
            ->first();
            
        $data = $rawData && $rawData->data ? json_decode($rawData->data, true) : [];
        data_set($data, $key, $value);
        
        \Illuminate\Support\Facades\DB::connection('mysql')
            ->table('tenants')
            ->where('id', $this->id)
            ->update(['data' => json_encode($data)]);
    }

    // Relationships
    public function domains()
    {
        return $this->hasMany(TenantDomain::class, 'tenant_id', 'id');
    }

    public function tenantSubscriptions()
    {
        return $this->hasMany(TenantSubscription::class, 'tenant_id', 'id');
    }

    public function currentSubscription()
    {
        return $this->hasOne(TenantSubscription::class, 'tenant_id', 'id')
            ->where('status', 'active')
            ->where('expires_at', '>=', now())
            ->latest();
    }
}