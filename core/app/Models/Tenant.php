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
    public static function createWithData(string $id, array $data): self
    {
        return static::create([
            'id' => $id,
            'data' => $data,
        ]);
    }

    public function getDatabaseName(): string
    {
        // Check for standard Stancl key first, then custom config
        return $this->getSetting('tenancy_db_name')
            ?? $this->getSetting('database_config.database')
            ?? 'tenant_' . $this->id;
    }

    public function isActive(): bool
    {
        return $this->getSetting('status') === 'active';
    }

    public function getSetting(string $key, $default = null)
    {
        // Access attribute safely
        $data = $this->getAttribute('data');

        // If null, it might not be loaded or empty.
        // Fallback to raw DB query to be absolutely sure in this debugging phase
        if (is_null($data)) {
            $rawData = \Illuminate\Support\Facades\DB::connection('mysql')
                ->table('tenants')
                ->where('id', $this->id)
                ->value('data');

            if ($rawData) {
                $data = json_decode($rawData, true);
                // Update model instance to avoid re-querying
                $this->setAttribute('data', $data);
            } else {
                return $default;
            }
        }

        return data_get($data, $key, $default);
    }

    public function setSetting(string $key, $value): void
    {
        $data = $this->data ?? [];
        data_set($data, $key, $value);
        $this->data = $data;

        // Save quietly to avoid triggering events if this is used during sensitive ops,
        // or just save normally. Since this method updates settings, save() is appropriate.
        // However, the original code did a raw update. Let's stick to raw update to be safe 
        // regarding not triggering 'updated' events if that was the intent, 
        // OR just use updateQuietly() if on newer Laravel.
        // Given the original code:

        \Illuminate\Support\Facades\DB::connection('mysql')
            ->table('tenants')
            ->where('id', $this->id)
            ->update(['data' => json_encode($data)]);

        // Also update local model to keep in sync
        $this->syncOriginalAttribute('data');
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