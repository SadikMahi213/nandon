<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $customers = Customer::where('is_active', true)
            ->when($request->search, fn ($q, $v) => $q->where('name', 'like', "%{$v}%")
                ->orWhere('phone', 'like', "%{$v}%"))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->orderBy('name')
            ->paginate($request->per_page ?? 20);

        return response()->json($customers);
    }

    public function show(Customer $customer): JsonResponse
    {
        return response()->json($customer->load('orders'));
    }

    public function due(Customer $customer): JsonResponse
    {
        $customer->calculateDue();
        return response()->json([
            'customer' => $customer->name,
            'total_due' => $customer->total_due,
            'credit_limit' => $customer->credit_limit,
            'is_over_limit' => $customer->total_due > $customer->credit_limit,
        ]);
    }
}
