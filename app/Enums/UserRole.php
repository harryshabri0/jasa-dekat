<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Provider = 'provider';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Customer',
            self::Provider => 'Provider',
            self::Admin => 'Admin',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Customer => 'customer.dashboard',
            self::Provider => 'provider.dashboard',
            self::Admin => 'admin.dashboard',
        };
    }
}

