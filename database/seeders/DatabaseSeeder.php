<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Warehouse;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Customer;
use App\Modules\User\Services\PermissionRegistrar;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        PermissionRegistrar::registerPermissions();

        $company = Company::create([
            'name' => 'Nandon Foods Limited',
            'code' => 'NFL-001',
            'address' => 'Dhaka, Bangladesh',
            'phone' => '+880-XXX-XXXXXX',
            'email' => 'info@nandonfoods.com',
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@nandon.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'phone' => '+880-XXX-XXXXXX',
            'is_active' => true,
        ]);
        $admin->assignRole('super_admin');

        // Create default warehouse
        Warehouse::create([
            'company_id' => $company->id,
            'name' => 'Main Cold Storage',
            'code' => 'WH-001',
            'type' => 'cold_storage',
            'temperature_min' => -18,
            'temperature_max' => -10,
            'capacity_kg' => 100000,
            'is_active' => true,
        ]);

        Warehouse::create([
            'company_id' => $company->id,
            'name' => 'Processing Plant',
            'code' => 'WH-002',
            'type' => 'processing',
            'is_active' => true,
        ]);

        // Product categories
        $wholeChicken = ProductCategory::create([
            'company_id' => $company->id,
            'name' => 'Whole Chicken',
            'slug' => 'whole-chicken',
        ]);

        $cutPieces = ProductCategory::create([
            'company_id' => $company->id,
            'name' => 'Cut Pieces',
            'slug' => 'cut-pieces',
        ]);

        $marinated = ProductCategory::create([
            'company_id' => $company->id,
            'name' => 'Marinated Products',
            'slug' => 'marinated-products',
        ]);

        // Products
        Product::create([
            'company_id' => $company->id,
            'name' => 'Whole Fresh Chicken',
            'sku' => 'WFC-001',
            'category_id' => $wholeChicken->id,
            'product_type' => 'raw_chicken',
            'unit_price' => 180,
            'cost_price' => 150,
            'wholesale_price' => 165,
            'minimum_stock' => 500,
            'maximum_stock' => 5000,
            'current_stock' => 1000,
            'unit' => 'kg',
        ]);

        Product::create([
            'company_id' => $company->id,
            'name' => 'Chicken Breast (Boneless)',
            'sku' => 'CBB-001',
            'category_id' => $cutPieces->id,
            'product_type' => 'processed_chicken',
            'unit_price' => 320,
            'cost_price' => 260,
            'wholesale_price' => 290,
            'minimum_stock' => 200,
            'maximum_stock' => 3000,
            'current_stock' => 500,
            'unit' => 'kg',
        ]);

        Product::create([
            'company_id' => $company->id,
            'name' => 'Chicken Drumstick',
            'sku' => 'CDS-001',
            'category_id' => $cutPieces->id,
            'product_type' => 'processed_chicken',
            'unit_price' => 250,
            'cost_price' => 200,
            'wholesale_price' => 225,
            'minimum_stock' => 200,
            'maximum_stock' => 2500,
            'current_stock' => 500,
            'unit' => 'kg',
        ]);

        Product::create([
            'company_id' => $company->id,
            'name' => 'Frozen Whole Chicken',
            'sku' => 'FWC-001',
            'category_id' => $wholeChicken->id,
            'product_type' => 'frozen_product',
            'unit_price' => 220,
            'cost_price' => 180,
            'wholesale_price' => 195,
            'minimum_stock' => 300,
            'maximum_stock' => 4000,
            'current_stock' => 800,
            'unit' => 'kg',
        ]);

        // Demo dealer
        Customer::create([
            'company_id' => $company->id,
            'name' => 'Rahim Store',
            'code' => 'DLR-001',
            'type' => 'dealer',
            'phone' => '+880-17XX-XXXXXX',
            'address' => 'Mirpur, Dhaka',
            'district' => 'Dhaka',
            'credit_limit' => 500000,
            'is_active' => true,
        ]);

        Customer::create([
            'company_id' => $company->id,
            'name' => 'Karim Chicken House',
            'code' => 'DLR-002',
            'type' => 'dealer',
            'phone' => '+880-18XX-XXXXXX',
            'address' => 'Uttara, Dhaka',
            'district' => 'Dhaka',
            'credit_limit' => 300000,
            'is_active' => true,
        ]);

        // Create demo operator user
        $operator = User::create([
            'name' => 'Production Operator',
            'email' => 'operator@nandon.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'is_active' => true,
        ]);
        $operator->assignRole('operator');

        $manager = User::create([
            'name' => 'Plant Manager',
            'email' => 'manager@nandon.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'is_active' => true,
        ]);
        $manager->assignRole('manager');

        $accountant = User::create([
            'name' => 'Accountant',
            'email' => 'accountant@nandon.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'is_active' => true,
        ]);
        $accountant->assignRole('accountant');
    }
}
