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