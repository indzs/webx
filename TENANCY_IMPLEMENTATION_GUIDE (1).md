# Multi-Tenancy System Implementation Guide

## Table of Contents
- [Overview](#overview)
- [What is Multi-Tenancy?](#what-is-multi-tenancy)
- [System Architecture](#system-architecture)
- [Implementation Steps](#implementation-steps)

## Overview
This comprehensive guide provides step-by-step instructions for implementing a complete multi-tenancy system in Laravel applications. You can apply these steps to any similar Laravel project to add multi-tenant functionality.

## What is Multi-Tenancy?

Multi-tenancy is an architecture where a single application instance serves multiple customers (tenants), with each tenant's data isolated from others. In this implementation:

- **Each tenant gets their own database** for complete data isolation
- **Each tenant can have custom domains or subdomains** (e.g., client1.yourapp.com or customdomain.com)
- **All tenants share the same application codebase** for easier maintenance
- **A central database manages all tenants** and their configurations

### Use Cases
- **SaaS Applications**: Software-as-a-Service platforms serving multiple businesses
- **Multi-Store E-commerce**: One platform managing multiple stores
- **Educational Platforms**: Separate instances for different schools/institutions
- **Agency Management**: Managing multiple client websites from one admin panel

## System Architecture

### Database Structure
```
┌─────────────────────────────────────┐
│     CENTRAL DATABASE (Main)         │
├─────────────────────────────────────┤
│ - tenants table                     │
│ - tenant_domains table              │
│ - tenant_subscriptions table        │
│ - subscription_plans table          │
│ - admins table                      │
└─────────────────────────────────────┘
              │
              │ manages
              ▼
┌──────────────┬──────────────┬──────────────┐
│ TENANT DB 1  │ TENANT DB 2  │ TENANT DB 3  │
├──────────────┼──────────────┼──────────────┤
│ - users      │ - users      │ - users      │
│ - orders     │ - orders     │ - orders     │
│ - products   │ - products   │ - products   │
│ - ...        │ - ...        │ - ...        │
└──────────────┴──────────────┴──────────────┘
```

### Request Flow
```
User Request (tenant1.yourapp.com)
         ↓
   Middleware identifies tenant
         ↓
   Switches to Tenant Database
         ↓
   Application processes request
         ↓
   Returns response with tenant data
```

## Implementation Steps

### Quick Reference Summary

This guide covers 14 major steps to implement multi-tenancy:

1. **Package Installation** - Install Stancl Tenancy package
2. **Configuration** - Set up tenancy config file
3. **Database Migrations** - Create central tables for tenants, domains, subscriptions
4. **Models** - Create Tenant, TenantDomain, and TenantSubscription models
5. **Middleware** - Implement domain-based tenant identification
6. **Service Provider** - Register tenancy events and jobs
7. **Routing** - Set up tenant-specific routes
8. **Helper Functions** - Create utility functions for tenant operations
9. **Controllers** - Build admin panel for tenant management
10. **Database Configuration** - Configure tenant database connections
11. **Testing** - Verify tenant isolation and database switching
12. **Best Practices** - Learn database management patterns
13. **Troubleshooting** - Common issues and solutions
14. **Production Deployment** - Final checklist before going live

**Estimated Implementation Time**: 4-8 hours depending on project complexity

---

---

## Step 1: Package Installation

### 1.1 Composer Package Add
```bash
composer require stancl/tenancy:"^3.9"
```

### 1.2 Verify in composer.json
```json
"require": {
    "stancl/tenancy": "^3.9"
}
```

---

## Step 2: Configuration Files

### 2.1 Create Tenancy Configuration File
**File:** `core/config/tenancy.php`

**Purpose**: This configuration file defines how the tenancy system behaves, including which models to use, how databases are managed, and which features are enabled.

```php
<?php
declare(strict_types=1);

use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Database\Models\Tenant;

return [
    'tenant_model' => App\Models\Tenant::class,
    'id_generator' => Stancl\Tenancy\UUIDGenerator::class,
    'domain_model' => App\Models\TenantDomain::class,
    
    'central_domains' => [
        'whmlab.test', // Your main domain
    ],
    
    'bootstrappers' => [
        Stancl\Tenancy\Bootstrappers\DatabaseTenancyBootstrapper::class,
        Stancl\Tenancy\Bootstrappers\CacheTenancyBootstrapper::class,
        Stancl\Tenancy\Bootstrappers\FilesystemTenancyBootstrapper::class,
        Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper::class,
    ],
    
    'database' => [
        'central_connection' => env('DB_CONNECTION', 'mysql'),
        'template_tenant_connection' => 'mysql',
        'prefix' => '',
        'suffix' => '',
        'managers' => [
            'mysql' => Stancl\Tenancy\TenantDatabaseManagers\MySQLDatabaseManager::class,
        ],
    ],
    
    'cache' => [
        'tag_base' => 'tenant',
    ],
    
    'filesystem' => [
        'disks' => ['public'],
        'suffix_base' => '_tenant',
        'root_override' => [
            'public' => '%storage_path%/app/public/',
        ],
    ],
];
```

**Important Notes:**
- Add your main domain to the `central_domains` array (e.g., 'yourdomain.com', 'localhost')
- Update `tenant_model` and `domain_model` paths to match your custom model locations
- The central domain is where your admin panel will be accessed

---

## Step 3: Database Migrations

### 3.1 Main Tenants Table Migration
**File:** `core/database/migrations/2019_09_15_000010_create_tenants_table.php`

**Purpose**: This migration creates the central `tenants` table that stores basic tenant information. Each tenant is identified by a unique ID and can store custom data in JSON format.

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->timestamps();
            $table->json('data')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
```

### 3.2 Tenant Domains Table Migration
**File:** `core/database/migrations/2025_10_28_081634_create_tenant_domains_table.php`

**Purpose**: This migration creates the `tenant_domains` table that maps domains/subdomains to specific tenants. Each tenant can have multiple domains.

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_domains', function (Blueprint $table) {
            $table->id();
            $table->string('domain')->unique();
            $table->string('tenant_id');
            $table->string('type')->default('subdomain'); // subdomain or custom
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index(['domain']);
            $table->index(['tenant_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_domains');
    }
};
```

### 3.3 Tenant Subscriptions Table Migration
**File:** `core/database/migrations/2025_11_07_064211_create_tenant_subscriptions_table.php`

**Purpose**: This migration creates the `tenant_subscriptions` table to manage tenant subscription plans, billing cycles, and feature access.

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id');
            $table->foreignId('subscription_plan_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->date('started_at');
            $table->date('expires_at');
            $table->decimal('price_paid', 10, 2)->nullable();
            $table->json('plan_features')->nullable();
            $table->timestamps();
            
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_subscriptions');
    }
};
```

### 3.4 Run Migrations

**Command**: Run this command to create all tables in your central database:

```bash
cd core
php artisan migrate
```

**Important**: These migrations run on your CENTRAL database only. Tenant-specific databases will be created and migrated automatically when creating new tenants.

---

## Step 4: Models

### 4.1 Tenant Model
**File:** `core/app/Models/Tenant.php`

**Purpose**: This is the core model that represents each tenant in your system. It extends Stancl's base Tenant model and adds custom functionality for managing tenant data, settings, and database connections.

```php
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
```

### 4.2 TenantDomain Model
**File:** `core/app/Models/TenantDomain.php`

**Purpose**: This model manages the relationship between domains and tenants. It handles both subdomains (e.g., client1.yourapp.com) and custom domains (e.g., client-custom-domain.com).

```php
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

    public function isSubdomain(): bool
    {
        return $this->type === 'subdomain';
    }

    public function isCustomDomain(): bool
    {
        return $this->type === 'custom';
    }
}
```

### 4.3 TenantSubscription Model
**File:** `core/app/Models/TenantSubscription.php`

**Purpose**: This model tracks tenant subscriptions, including plan details, payment status, subscription duration, and feature access. It's stored in the central database to manage billing across all tenants.

```php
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
```

---

## Step 5: Middleware

### 5.1 Custom Tenancy Initialization Middleware
**File:** `core/app/Http/Middleware/InitializeTenancyByDomain.php`

**Purpose**: This middleware is the heart of the multi-tenancy system. It:
1. Identifies which tenant is being accessed based on the domain
2. Switches the database connection to that tenant's database
3. Makes tenant information available throughout the request lifecycle

```php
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
```

### 5.2 Subscription Check Middleware (Optional)
**File:** `core/app/Http/Middleware/CheckSubscriptionExpiry.php`

**Purpose**: This middleware checks if a tenant's subscription is still active and valid. It automatically:
1. Updates expired subscriptions to 'expired' status
2. Redirects users to subscription renewal page if subscription has expired
3. Prevents access to tenant sites with inactive subscriptions

```php
<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\TenantSubscription;

class CheckSubscriptionExpiry
{
    public function handle(Request $request, Closure $next)
    {
        // Skip for admin panel
        if ($request->is('admin/*')) {
            return $next($request);
        }

        $currentDomain = $request->getHost();
        $tenant = $this->getTenantByDomain($currentDomain);

        if ($tenant) {
            $this->checkAndUpdateExpiredSubscriptions($tenant);
            
            $activeSubscription = $tenant->currentSubscription;
            
            if (!$activeSubscription) {
                return $this->handleExpiredSubscription($tenant);
            }
        }

        return $next($request);
    }

    private function getTenantByDomain($domain)
    {
        return Tenant::whereHas('domains', function($query) use ($domain) {
            $query->where('domain', $domain);
        })->first();
    }

    private function checkAndUpdateExpiredSubscriptions(Tenant $tenant)
    {
        TenantSubscription::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);
    }

    private function handleExpiredSubscription(Tenant $tenant)
    {
        // Redirect to subscription expired page
        return redirect()->route('subscription.expired');
    }
}
```

---

## Step 6: Service Provider

### 6.1 TenancyServiceProvider
**File:** `core/app/Providers/TenancyServiceProvider.php`

**Purpose**: This service provider:
1. Registers event listeners for tenant lifecycle events (created, deleted, etc.)
2. Defines automated jobs that run when tenants are created or deleted
3. Loads tenant-specific routes and configurations

```php
<?php
namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Stancl\JobPipeline\JobPipeline;
use Stancl\Tenancy\Events;
use Stancl\Tenancy\Jobs;
use Stancl\Tenancy\Listeners;

class TenancyServiceProvider extends ServiceProvider
{
    public function events()
    {
        return [
            Events\TenantCreated::class => [
                JobPipeline::make([
                    Jobs\CreateDatabase::class,
                    Jobs\MigrateDatabase::class,
                ])->send(function (Events\TenantCreated $event) {
                    return $event->tenant;
                })->shouldBeQueued(false),
            ],
            
            Events\TenantDeleted::class => [
                JobPipeline::make([
                    Jobs\DeleteDatabase::class,
                ])->send(function (Events\TenantDeleted $event) {
                    return $event->tenant;
                })->shouldBeQueued(false),
            ],

            Events\TenancyInitialized::class => [
                Listeners\BootstrapTenancy::class,
            ],

            Events\TenancyEnded::class => [
                Listeners\RevertToCentralContext::class,
            ],
        ];
    }

    public function boot()
    {
        foreach ($this->events() as $event => $listeners) {
            foreach ($listeners as $listener) {
                if ($listener instanceof JobPipeline) {
                    $listener->send(fn ($event) => $event->tenant)->register();
                } else {
                    Event::listen($event, $listener);
                }
            }
        }

        $this->mapTenantRoutes();
    }

    protected function mapTenantRoutes()
    {
        if (file_exists(base_path('routes/tenant.php'))) {
            Route::middleware('web')
                ->namespace('App\Http\Controllers')
                ->group(base_path('routes/tenant.php'));
        }
    }

    public function register()
    {
        //
    }
}
```

### 6.2 Register Service Provider
**File:** `core/bootstrap/providers.php`

**Action Required**: Add the TenancyServiceProvider to the providers array so Laravel loads it on every request.

```php
<?php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\EventServiceProvider::class,
    App\Providers\BladeDirectivesServiceProvider::class,
    App\Providers\TenancyServiceProvider::class, // Add this line
];
```

---

## Step 7: Routing Configuration

### 7.1 Create Tenant Routes File
**File:** `core/routes/tenant.php`

**Purpose**: This file contains all routes that should be accessible on tenant domains. These routes automatically use the tenant's database connection.

```php
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    
    // Tenant Home
    Route::get('/', 'SiteController@index')->name('tenant.home');
    
    // Add all your tenant-specific routes here
    Route::get('/about', 'SiteController@about')->name('tenant.about');
    Route::get('/contact', 'SiteController@contact')->name('tenant.contact');
    
    // More tenant routes...
});
```

### 7.2 Admin Routes for Tenant Management
**File:** `core/routes/admin.php` (Add these routes)

```php
// Tenant Management Routes
Route::controller('TenantController')->prefix('tenants')->name('tenants.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('create', 'create')->name('create');
    Route::post('store', 'store')->name('store');
    Route::get('{tenant}', 'show')->name('show');
    Route::get('{tenant}/edit', 'edit')->name('edit');
    Route::post('{tenant}/update', 'update')->name('update');
    Route::post('{tenant}/delete', 'delete')->name('delete');
});
```

### 7.3 Register Tenancy Middleware
**File:** `core/bootstrap/app.php`

**Action Required**: Register the tenancy middleware in Laravel's middleware stack to enable automatic tenant identification.

```php
use App\Http\Middleware\InitializeTenancyByDomain;

// In middleware configuration
->withMiddleware(function (Middleware $middleware) {
    $middleware->group('web',[
        // ... other middleware
        InitializeTenancyByDomain::class, // Add this
        // ... other middleware
    ]);

    $middleware->alias([
        // ... other aliases
        'tenancy' => InitializeTenancyByDomain::class,
        'subscription.check' => \App\Http\Middleware\CheckSubscriptionExpiry::class,
    ]);
})
```

---

## Step 8: Helper Functions

### 8.1 Add Tenant Helper Functions
**File:** `core/app/Http/Helpers/helpers.php`

**Purpose**: These helper functions provide convenient ways to check tenant context and retrieve tenant information throughout your application.

```php
/**
 * Check if the current request is for a tenant site (not the central admin panel)
 * Returns true if accessing a tenant domain, false if accessing central domain
 */
function isTenant()
{
    $request = request();
    $host = $request->getHost();
    $centralDomains = config('tenancy.central_domains', []);
    
    return !in_array($host, $centralDomains);
}

/**
 * Get the current tenant's ID from the request attributes
 * Returns null if not in a tenant context
 */
function currentTenantId()
{
    return request()->attributes->get('tenant_id');
}

/**
 * Initialize tenant-specific assets directory and copy default files
 * This creates a dedicated folder for each tenant's uploaded files and branding
 */
function initializeTenantAssets($tenantId)
{
    $tenantAssetsPath = public_path('assets/tenant/' . $tenantId);
    
    if (!file_exists($tenantAssetsPath)) {
        mkdir($tenantAssetsPath, 0755, true);
    }
    
    // Copy default logo
    $defaultLogo = public_path('assets/images/default-logo.png');
    if (file_exists($defaultLogo)) {
        copy($defaultLogo, $tenantAssetsPath . '/logo.png');
    }
}
```

---

## Step 9: Controllers

### 9.1 Admin Tenant Management Controller
**File:** `core/app/Http/Controllers/Admin/TenantController.php`

**Purpose**: This controller handles all admin operations for managing tenants including:
- Listing all tenants with their domains and subscriptions
- Creating new tenants with database setup
- Editing tenant information and settings
- Deleting tenants and their databases

```php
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
```

---

## Step 10: Database Configuration Updates

### 10.1 Add Tenant Database Connection
**File:** `core/config/database.php`

**Action Required**: Add a new 'tenant' connection configuration that will be used for tenant databases. The database name will be set dynamically by the middleware.

```php
'connections' => [
    // ... existing connections
    
    'tenant' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'database' => '', // Will be set dynamically
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'strict' => false,
    ],
],
```

---

## Step 11: Testing & Verification

### 11.1 Create Test Routes
Add debug routes to verify tenancy:

```php
// In routes/tenant.php
Route::get('/debug-tenant', function () {
    return [
        'tenant_id' => request()->attributes->get('tenant_id'),
        'database' => DB::select('SELECT DATABASE() as db')[0]->db,
        'connection' => DB::getDefaultConnection(),
    ];
});
```

### 11.2 Test Commands
```bash
# Create a test tenant
php artisan tinker
>>> $tenant = App\Models\Tenant::createWithData('test-tenant', ['name' => 'Test Tenant', 'status' => 'active'])
>>> App\Models\TenantDomain::create(['domain' => 'test.whmlab.test', 'tenant_id' => $tenant->id, 'type' => 'subdomain', 'is_primary' => true])

# Visit: http://test.whmlab.test
```

---

## Step 12: Important Notes & Best Practices

### 12.1 Database Connection Management
- **Central Database**: Always use `->on('mysql')` or set `protected $connection = 'mysql'` in models that should always use central DB
- **Tenant Database**: Automatically switched by middleware for tenant domains
- **Mixed Queries**: Use connection switching carefully:
  ```php
  $originalConnection = DB::getDefaultConnection();
  DB::setDefaultConnection('mysql'); // Switch to central
  // Do central DB work
  DB::setDefaultConnection($originalConnection); // Switch back
  ```

### 12.2 Model Configuration
- Models that should ALWAYS use central DB:
  - Tenant
  - TenantDomain
  - TenantSubscription
  - SubscriptionPlan
  - Admin models

- Models that should use tenant DB:
  - User (tenant users)
  - Orders
  - Products
  - Any tenant-specific data

### 12.3 File Storage
- Use separate storage paths for each tenant
- Tenant files: `storage/app/public/tenant_{id}/`
- Central files: `storage/app/public/`

### 12.4 Cache Management
- Each tenant has separate cache namespace
- Clear cache by tenant: `cache()->tags(['tenant' . $tenantId])->flush()`

### 12.5 Queue Jobs
- Tenant context is maintained in queued jobs
- Use `shouldBeQueued(true)` in TenancyServiceProvider for production

---

## Step 13: Common Issues & Solutions

### Issue 1: Database Not Switching
**Solution**: Check middleware order in bootstrap/app.php. InitializeTenancyByDomain should be in 'web' middleware group.

### Issue 2: Tenant Data Not Saving
**Solution**: Use `Tenant::createWithData()` method instead of normal `create()` or `save()`.

### Issue 3: Domain Not Found
**Solution**: 
- Check central_domains in config/tenancy.php
- Verify domain exists in tenant_domains table
- Check DNS/hosts file configuration

### Issue 4: Migration Fails on Tenant DB
**Solution**:
- Ensure database exists before running migrations
- Use `--database=tenant` flag when running migrations manually
- Check database user permissions

---

## Step 14: Production Deployment Checklist

- [ ] Update `.env` with production database credentials
- [ ] Configure central_domains in config/tenancy.php
- [ ] Set up DNS/subdomain wildcard (*.yourdomain.com)
- [ ] Enable queue system for tenant creation (set shouldBeQueued to true)
- [ ] Set up backup system for both central and tenant databases
- [ ] Configure proper file permissions for tenant assets
- [ ] Test tenant creation and deletion
- [ ] Test domain switching
- [ ] Test subscription expiry handling
- [ ] Set up monitoring and logging

---

## Conclusion

By following this comprehensive implementation guide, you can successfully add a complete multi-tenancy system to any Laravel application.

**Key Points to Remember:**
1. **Central Database** = Main database that stores tenant information and configurations
2. **Tenant Database** = Each tenant has their own isolated database for their specific data
3. **Middleware** = Automatically switches database connections based on the accessed domain
4. **Model Connections** = Must explicitly specify which database connection each model should use
5. **Migrations** = Need to be run on both central and tenant databases appropriately

**Next Steps for Production:**
- Create admin panel views for tenant management
- Implement comprehensive subscription management system
- Integrate payment gateway for subscriptions
- Set up automated email notifications for tenant events
- Configure monitoring and alerting systems
- Implement backup and disaster recovery procedures
- Add security measures (rate limiting, DDoS protection)
- Set up proper logging and error tracking

**Additional Enhancements:**
- Multi-language support for tenant sites
- Custom branding per tenant (logos, colors, themes)
- Tenant analytics and reporting dashboard
- API access for tenant management
- Automated billing and invoicing
- Resource usage tracking and limits
- Tenant impersonation for support purposes

For questions, issues, or contributions, please refer to the official Stancl Tenancy documentation at: https://tenancyforlaravel.com/docs
