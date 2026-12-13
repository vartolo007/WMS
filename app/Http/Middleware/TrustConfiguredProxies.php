<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies;

/**
 * Trusts the X-Forwarded-* headers of the proxies named in `config('wms.trusted_proxies')` (TRUSTED_PROXIES):
 * on a host that ends HTTPS at a load balancer or Cloudflare, the app then knows the request was secure and
 * builds https:// links. Empty (the default) trusts nobody, so a client cannot fake its address or scheme.
 * Read on every request, not at boot, because the config is not loaded yet when middleware is registered.
 */
class TrustConfiguredProxies extends TrustProxies
{
    protected function proxies()
    {
        $proxies = trim((string) config('wms.trusted_proxies'));

        if ($proxies === '') {
            return null;
        }

        return in_array($proxies, ['*', '**'], true)
            ? $proxies
            : array_values(array_filter(array_map('trim', explode(',', $proxies))));
    }
}
