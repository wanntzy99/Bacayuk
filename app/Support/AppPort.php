<?php

namespace App\Support;

use Illuminate\Http\Request;

class AppPort
{
    public const MODE_CUSTOMER = 'customer';
    public const MODE_ADMIN = 'admin';
    public const MODE_UNIFIED = 'unified';

    public const CUSTOMER_PORT = 8000;
    public const ADMIN_PORT = 8001;

    public const CUSTOMER_COOKIE = 'bacayuk_customer_session';
    public const ADMIN_COOKIE = 'bacayuk_admin_session';

    /**
     * Determine active application mode based on explicit config or request port.
     */
    public static function mode(?Request $request = null): string
    {
        $configured = config('app.port_mode');
        if (in_array($configured, [self::MODE_CUSTOMER, self::MODE_ADMIN, self::MODE_UNIFIED], true)) {
            return $configured;
        }

        $port = self::resolvePort($request);

        return match ($port) {
            self::ADMIN_PORT => self::MODE_ADMIN,
            self::CUSTOMER_PORT => self::MODE_CUSTOMER,
            default => self::MODE_UNIFIED,
        };
    }

    public static function isAdminPort(?Request $request = null): bool
    {
        return self::mode($request) === self::MODE_ADMIN;
    }

    public static function isCustomerPort(?Request $request = null): bool
    {
        return self::mode($request) === self::MODE_CUSTOMER;
    }

    public static function sessionCookieName(?Request $request = null): ?string
    {
        return match (self::mode($request)) {
            self::MODE_ADMIN => self::ADMIN_COOKIE,
            self::MODE_CUSTOMER => self::CUSTOMER_COOKIE,
            default => null,
        };
    }

    public static function customerBaseUrl(?Request $request = null): string
    {
        $host = $request?->getHost() ?: '127.0.0.1';
        $scheme = $request?->getScheme() ?: 'http';

        return config('app.customer_url') ?: "{$scheme}://{$host}:" . self::CUSTOMER_PORT;
    }

    public static function adminBaseUrl(?Request $request = null): string
    {
        $host = $request?->getHost() ?: '127.0.0.1';
        $scheme = $request?->getScheme() ?: 'http';

        return config('app.admin_url') ?: "{$scheme}://{$host}:" . self::ADMIN_PORT;
    }

    private static function resolvePort(?Request $request = null): int
    {
        if ($request) {
            return (int) $request->getPort();
        }

        if (! empty($_SERVER['HTTP_HOST']) && preg_match('/:(\d+)$/', (string) $_SERVER['HTTP_HOST'], $matches)) {
            return (int) $matches[1];
        }

        return (int) ($_SERVER['SERVER_PORT'] ?? 0);
    }
}
