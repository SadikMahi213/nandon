<?php

namespace App\Modules\Shared\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case SUPERVISOR = 'supervisor';
    case OPERATOR = 'operator';
    case DEALER = 'dealer';
    case ACCOUNTANT = 'accountant';
    case AUDITOR = 'auditor';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN => 'Admin',
            self::MANAGER => 'Manager',
            self::SUPERVISOR => 'Supervisor',
            self::OPERATOR => 'Operator',
            self::DEALER => 'Dealer',
            self::ACCOUNTANT => 'Accountant',
            self::AUDITOR => 'Auditor',
        };
    }
}
