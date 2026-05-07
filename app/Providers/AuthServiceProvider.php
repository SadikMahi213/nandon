<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Delivery;
use App\Models\Payment;
use App\Models\Customer;
use App\Models\Wastage;
use App\Models\RawMaterialIntake;
use App\Modules\User\Policies\UserPolicy;
use App\Modules\Order\Policies\OrderPolicy;
use App\Modules\Inventory\Policies\ProductPolicy;
use App\Modules\Delivery\Policies\DeliveryPolicy;
use App\Modules\DuePayment\Policies\PaymentPolicy;
use App\Modules\Dealer\Policies\DealerPolicy;
use App\Modules\Wastage\Policies\WastagePolicy;
use App\Modules\RawMaterial\Policies\RawMaterialPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
        Order::class => OrderPolicy::class,
        Product::class => ProductPolicy::class,
        Delivery::class => DeliveryPolicy::class,
        Payment::class => PaymentPolicy::class,
        Customer::class => DealerPolicy::class,
        Wastage::class => WastagePolicy::class,
        RawMaterialIntake::class => RawMaterialPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Gate definitions
        \Illuminate\Support\Facades\Gate::define('view-dashboard', fn(User $user) => $user->can('view_dashboard'));
        \Illuminate\Support\Facades\Gate::define('view-reports', fn(User $user) => $user->can('view_reports'));
        \Illuminate\Support\Facades\Gate::define('view-audit-logs', fn(User $user) => $user->can('view_audit_logs'));
        \Illuminate\Support\Facades\Gate::define('manage-settings', fn(User $user) => $user->can('manage_settings'));
        \Illuminate\Support\Facades\Gate::define('manage-roles', fn(User $user) => $user->can('manage_roles'));
    }
}
