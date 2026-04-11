<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stancl\Tenancy\Middleware\IdentificationMiddleware;
use App\Models\Tenant;
use App\Models\TenantDomain;

class InitializeTenancyByDomain extends IdentificationMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();
        
        // Check if this is central domain
        if ($this->isCentralDomain($host)) {
            return $next($request);
        }

        try {
            // Manual tenant resolution from MAIN database
            $tenant = $this->resolveTenantManually($host);

            if ($tenant) {
                // Get database config from MAIN database
                $dbConfig = $this->getTenantDatabaseConfigFromMain($tenant->id);
                
                if (!$dbConfig) {
                    abort(503, 'Service temporarily unavailable');
                }

                // Switch to tenant database
                $this->switchToTenantDatabase($dbConfig);

                // Store tenant info in request
                $request->attributes->set('tenant_id', $tenant->id);
                $request->attributes->set('tenant_domain', $host);

                return $next($request);
            } else {
                abort(404, 'Tenant not found');
            }
        } catch (\Exception $e) {
            Log::error('Tenancy initialization failed: ' . $e->getMessage());
            abort(503, 'Service temporarily unavailable');
        }
    }

    protected function isCentralDomain(string $domain): bool
    {
        $centralDomains = config('tenancy.central_domains', []);
        return in_array($domain, $centralDomains);
    }

    protected function resolveTenantManually(string $domain): ?Tenant
    {
        // FORCE main database connection
        $originalConnection = \Illuminate\Support\Facades\DB::getDefaultConnection();
        \Illuminate\Support\Facades\DB::setDefaultConnection('mysql');
        
        // Find tenant domain
        $tenantDomain = TenantDomain::where('domain', $domain)->first();
        
        if (!$tenantDomain) {
            \Illuminate\Support\Facades\DB::setDefaultConnection($originalConnection);
            return null;
        }
        
        $tenant = $tenantDomain->tenant;
        \Illuminate\Support\Facades\DB::setDefaultConnection($originalConnection);
        
        return $tenant && $tenant->isActive() ? $tenant : null;
    }

    protected function getTenantDatabaseConfigFromMain(string $tenantId): ?array
    {
        $rawData = \Illuminate\Support\Facades\DB::connection('mysql')
            ->table('tenants')
            ->where('id', $tenantId)
            ->first();
            
        if (!$rawData) return null;
        
        $data = json_decode($rawData->data, true);
        return $data['database_config'] ?? null;
    }

    protected function switchToTenantDatabase(array $dbConfig): void
    {
        config([
            'database.connections.tenant' => array_merge(
                config('database.connections.mysql'),
                $dbConfig
            )
        ]);
        
        \Illuminate\Support\Facades\DB::purge('tenant');
        \Illuminate\Support\Facades\DB::reconnect('tenant');
        \Illuminate\Support\Facades\DB::setDefaultConnection('tenant');
    }
}