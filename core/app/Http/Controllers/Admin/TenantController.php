<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\TenantDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class TenantController extends Controller
{
    public function testConnection(Request $request)
    {
        $request->validate([
            'remote_db_host' => 'required|string',
            'remote_db_port' => 'required|numeric',
            'remote_db_name' => 'required|string',
            'remote_db_username' => 'required|string',
            // password is null/optional
        ]);

        $config = [
            'driver' => 'mysql',
            'host' => $request->remote_db_host,
            'port' => $request->remote_db_port,
            'database' => $request->remote_db_name,
            'username' => $request->remote_db_username,
            'password' => $request->remote_db_password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ];

        try {
            // Use a temporary connection
            config(['database.connections.tenant_test_ajax' => $config]);
            DB::purge('tenant_test_ajax'); // Ensure fresh connection

            // Try to connect
            DB::connection('tenant_test_ajax')->getPdo();

            return response()->json([
                'success' => true,
                'message' => 'Connection successful!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage()
            ]);
        }
    }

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
        $rules = [
            'name' => 'required|string|max:255',
            'domain' => 'required|string|max:255|unique:tenant_domains,domain',
            'domain_type' => 'required|in:subdomain,custom',
        ];

        if ($request->has('use_external_db')) {
            $rules['remote_db_host'] = 'required|string';
            $rules['remote_db_port'] = 'required|numeric';
            $rules['remote_db_name'] = 'required|string';
            $rules['remote_db_username'] = 'required|string';
            $rules['remote_db_password'] = 'nullable|string';
        } else {
            $rules['database_name'] = 'required|string|max:255';
        }

        $request->validate($rules);

        // Database configuration setup
        if ($request->has('use_external_db')) {
            $databaseConfig = [
                'host' => $request->remote_db_host,
                'port' => $request->remote_db_port,
                'database' => $request->remote_db_name,
                'username' => $request->remote_db_username,
                'password' => $request->remote_db_password,
            ];
            $dbType = 'remote';

            // Test connection to external database
            try {
                $connectionConfig = array_merge($databaseConfig, [
                    'driver' => 'mysql',
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                ]);

                config(['database.connections.tenant_test_connection' => $connectionConfig]);
                DB::purge('tenant_test_connection');
                DB::connection('tenant_test_connection')->getPdo();

            } catch (\Exception $e) {
                $notify[] = ['error', 'Could not connect to external database: ' . $e->getMessage()];
                return back()->withInput()->withNotify($notify);
            }

        } else {
            $databaseConfig = [
                'host' => env('DB_HOST'),
                'port' => env('DB_PORT'),
                'database' => $request->database_name,
                'username' => env('DB_USERNAME'),
                'password' => env('DB_PASSWORD'),
            ];
            $dbType = 'local';
        }

        try {
            DB::beginTransaction();

            $tenantId = Str::uuid();

            $creationData = [
                'name' => $request->name,
                'status' => 'active',
                'db_type' => $dbType,
                'database_config' => $databaseConfig,
                'tenancy_db_name' => $databaseConfig['database'],
                'tenancy_db_host' => $databaseConfig['host'],
                'tenancy_db_port' => $databaseConfig['port'],
                'tenancy_db_username' => $databaseConfig['username'],
                'tenancy_db_password' => $databaseConfig['password'],
            ];

            if ($dbType === 'remote') {
                $now = now();
                DB::table('tenants')->insert([
                    'id' => $tenantId,
                    'data' => json_encode($creationData),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $tenant = Tenant::findOrFail($tenantId);
            } else {
                $tenant = Tenant::createWithData($tenantId, $creationData);
            }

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

            DB::commit();

            // Run migrations
            try {
                if ($dbType === 'remote') {
                    // Import webx.sql instead of running migrations
                    $sqlPath = base_path('webx.sql');
                    if (file_exists($sqlPath)) {
                        $sql = file_get_contents($sqlPath);

                        // Setup dynamic connection for import
                        config([
                            'database.connections.tenant_import' => array_merge($databaseConfig, [
                                'driver' => 'mysql',
                                'charset' => 'utf8mb4',
                                'collation' => 'utf8mb4_unicode_ci',
                            ])
                        ]);

                        // Purge and connect
                        DB::purge('tenant_import');
                        DB::connection('tenant_import')->unprepared($sql);

                        \Illuminate\Support\Facades\Log::info("Successfully imported webx.sql for tenant {$tenant->id}");
                    } else {
                        \Illuminate\Support\Facades\Log::warning("webx.sql not found at {$sqlPath}. Running standard migrations instead.");
                        Artisan::call('tenants:migrate', [
                            '--tenants' => [$tenant->id],
                        ]);
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Tenant migration failed: ' . $e->getMessage());
                $notify[] = ['warning', 'Tenant created but database setup had issues: ' . $e->getMessage()];
                return redirect()->route('admin.tenants.index')->withNotify($notify);
            }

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
        try {
            config(['database.connections.tenant.database' => $dbName]);
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations',
                '--force' => true,
            ]);
        } catch (\Exception $e) {
            //
        }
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
            $dbType = $tenant->getSetting('db_type', 'local');

            if ($dbType === 'local') {
                DB::statement("DROP DATABASE IF EXISTS `{$dbName}`");
            }

            $tenant->delete();

            $notify[] = ['success', 'Tenant deleted successfully'];
            return redirect()->route('admin.tenants.index')->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', 'Error: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }
}