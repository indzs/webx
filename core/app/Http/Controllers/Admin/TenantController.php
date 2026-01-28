<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\TenantDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    public function index()
    {
        $pageTitle = 'Tenant Management';
        $tenants = Tenant::with(['domains'])->latest()->paginate(getPaginate());
        return view('admin.tenants.index', compact('pageTitle', 'tenants'));
    }

    public function create()
    {
        $pageTitle = 'Create New Tenant';
        return view('admin.tenants.create', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'domain' => 'required|string|max:255|unique:tenant_domains,domain',
            'domain_type' => 'required|in:subdomain,custom',
            'database_name' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Generate tenant ID
            $tenantId = Str::uuid();

            // Database configuration
            $databaseConfig = [
                'host' => env('DB_HOST'),
                'port' => env('DB_PORT'),
                'database' => $request->database_name,
                'username' => env('DB_USERNAME'),
                'password' => env('DB_PASSWORD'),
            ];

            // Create tenant
            $tenant = Tenant::createWithData($tenantId, [
                'name' => $request->name,
                'status' => 'active',
                'db_type' => 'local',
                'database_config' => $databaseConfig,
            ]);

            // Create domain
            $domain = $request->domain;
            if ($request->domain_type == 'subdomain' && !str_contains($domain, '.')) {
                $domain = $domain . '.' . parse_url(env('APP_URL'), PHP_URL_HOST);
            }
            
            TenantDomain::create([
                'domain' => $domain,
                'tenant_id' => $tenant->id,
                'type' => $request->domain_type,
                'is_primary' => true,
            ]);

            // Create tenant database
            $this->createTenantDatabase($databaseConfig['database']);

            // Initialize tenant assets
            initializeTenantAssets($tenant->id);

            DB::commit();

            $notify[] = ['success', 'Tenant created successfully'];
            return redirect()->route('admin.tenants.index')->withNotify($notify);

        } catch (\Exception $e) {
            DB::rollback();
            $notify[] = ['error', 'Error: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    private function createTenantDatabase($dbName)
    {
        DB::statement("CREATE DATABASE IF NOT EXISTS `{$dbName}`");
        
        // Run migrations on tenant database
        config(['database.connections.tenant.database' => $dbName]);
        \Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations',
            '--force' => true,
        ]);
    }

    public function edit(Tenant $tenant)
    {
        $pageTitle = 'Edit Tenant';
        $tenant->load('domains');
        return view('admin.tenants.edit', compact('pageTitle', 'tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,suspended,inactive',
        ]);

        try {
            $tenant->setSetting('name', $request->name);
            $tenant->setSetting('status', $request->status);

            $notify[] = ['success', 'Tenant updated successfully'];
            return redirect()->route('admin.tenants.index')->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', 'Error: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    public function delete(Tenant $tenant)
    {
        try {
            // Delete tenant database
            $dbName = $tenant->getDatabaseName();
            DB::statement("DROP DATABASE IF EXISTS `{$dbName}`");
            
            // Delete tenant record (domains will be deleted via cascade)
            $tenant->delete();

            $notify[] = ['success', 'Tenant deleted successfully'];
            return redirect()->route('admin.tenants.index')->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', 'Error: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }
}