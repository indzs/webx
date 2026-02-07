<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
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

Route::get('/debug-tenant', function () {
    return [
        'tenant_id' => request()->attributes->get('tenant_id'),
        'database' => DB::select('SELECT DATABASE() as db')[0]->db,
        'connection' => DB::getDefaultConnection(),
    ];
});