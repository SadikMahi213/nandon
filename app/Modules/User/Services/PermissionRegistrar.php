<?php

namespace App\Modules\User\Services;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Modules\Shared\Enums\UserRole;

class PermissionRegistrar
{
    public static function registerPermissions(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'view_dashboard',
            'view_reports',

            // Raw Material
            'view_raw_material',
            'create_raw_material',
            'approve_raw_material',
            'edit_raw_material',
            'delete_raw_material',

            // Processing
            'view_processing',
            'create_processing',
            'edit_processing',
            'complete_processing',
            'delete_processing',

            // Inventory
            'view_inventory',
            'adjust_inventory',
            'view_stock_reports',

            // Products
            'view_products',
            'create_products',
            'edit_products',
            'delete_products',

            // Orders
            'view_orders',
            'create_orders',
            'edit_orders',
            'approve_orders',
            'cancel_orders',
            'delete_orders',

            // Deliveries
            'view_deliveries',
            'create_deliveries',
            'edit_deliveries',
            'verify_deliveries',
            'cancel_deliveries',
            'delete_deliveries',

            // Dealers/Customers
            'view_customers',
            'create_customers',
            'edit_customers',
            'delete_customers',

            // Payments
            'view_payments',
            'create_payments',
            'approve_payments',
            'edit_payments',
            'delete_payments',

            // Wastage
            'view_wastage',
            'report_wastage',
            'approve_wastage',
            'delete_wastage',

            // Fraud
            'view_fraud_alerts',
            'resolve_fraud_alerts',

            // Users & Roles
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'manage_roles',

            // Audit
            'view_audit_logs',

            // Settings
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => UserRole::SUPER_ADMIN->value, 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => UserRole::ADMIN->value, 'guard_name' => 'web']);
        $admin->syncPermissions([
            'view_dashboard', 'view_reports',
            'view_raw_material', 'create_raw_material', 'approve_raw_material', 'edit_raw_material',
            'view_processing', 'create_processing', 'edit_processing', 'complete_processing',
            'view_inventory', 'adjust_inventory', 'view_stock_reports',
            'view_products', 'create_products', 'edit_products',
            'view_orders', 'create_orders', 'edit_orders', 'approve_orders', 'cancel_orders',
            'view_deliveries', 'create_deliveries', 'edit_deliveries', 'verify_deliveries', 'cancel_deliveries',
            'view_customers', 'create_customers', 'edit_customers',
            'view_payments', 'create_payments', 'approve_payments', 'edit_payments',
            'view_wastage', 'report_wastage', 'approve_wastage',
            'view_fraud_alerts', 'resolve_fraud_alerts',
            'view_users', 'create_users', 'edit_users',
            'view_audit_logs', 'manage_settings',
        ]);

        $manager = Role::firstOrCreate(['name' => UserRole::MANAGER->value, 'guard_name' => 'web']);
        $manager->syncPermissions([
            'view_dashboard', 'view_reports',
            'view_raw_material', 'create_raw_material', 'approve_raw_material',
            'view_processing', 'create_processing', 'edit_processing', 'complete_processing',
            'view_inventory', 'view_stock_reports',
            'view_products', 'create_products', 'edit_products',
            'view_orders', 'create_orders', 'edit_orders', 'approve_orders', 'cancel_orders',
            'view_deliveries', 'create_deliveries', 'edit_deliveries', 'verify_deliveries', 'cancel_deliveries',
            'view_customers', 'create_customers', 'edit_customers',
            'view_payments', 'create_payments', 'approve_payments',
            'view_wastage', 'report_wastage', 'approve_wastage',
            'view_fraud_alerts',
        ]);

        $supervisor = Role::firstOrCreate(['name' => UserRole::SUPERVISOR->value, 'guard_name' => 'web']);
        $supervisor->syncPermissions([
            'view_dashboard',
            'view_raw_material', 'create_raw_material',
            'view_processing', 'create_processing', 'edit_processing', 'complete_processing',
            'view_inventory',
            'view_products',
            'view_orders', 'create_orders',
            'view_deliveries', 'create_deliveries', 'edit_deliveries',
            'view_customers', 'create_customers',
            'view_payments', 'create_payments',
            'view_wastage', 'report_wastage',
        ]);

        $operator = Role::firstOrCreate(['name' => UserRole::OPERATOR->value, 'guard_name' => 'web']);
        $operator->syncPermissions([
            'view_processing', 'create_processing', 'edit_processing',
            'view_inventory',
            'view_products',
            'view_wastage', 'report_wastage',
        ]);

        $accountant = Role::firstOrCreate(['name' => UserRole::ACCOUNTANT->value, 'guard_name' => 'web']);
        $accountant->syncPermissions([
            'view_dashboard', 'view_reports',
            'view_inventory', 'view_stock_reports',
            'view_orders',
            'view_customers',
            'view_payments', 'create_payments', 'approve_payments', 'edit_payments',
            'view_audit_logs',
        ]);

        $auditor = Role::firstOrCreate(['name' => UserRole::AUDITOR->value, 'guard_name' => 'web']);
        $auditor->syncPermissions([
            'view_dashboard', 'view_reports',
            'view_raw_material',
            'view_processing',
            'view_inventory', 'view_stock_reports',
            'view_products',
            'view_orders',
            'view_deliveries',
            'view_customers',
            'view_payments',
            'view_wastage',
            'view_fraud_alerts', 'resolve_fraud_alerts',
            'view_audit_logs',
        ]);

        $dealer = Role::firstOrCreate(['name' => UserRole::DEALER->value, 'guard_name' => 'web']);
        $dealer->syncPermissions([
            'view_orders', 'view_deliveries',
            'view_payments', 'create_payments',
        ]);
    }
}
