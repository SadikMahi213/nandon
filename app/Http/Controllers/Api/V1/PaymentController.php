<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Payment;
use App\Modules\DuePayment\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $payments = Payment::with(['customer', 'receiver'])
            ->when($request->customer_id, fn ($q, $v) => $q->where('customer_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->from, fn ($q, $v) => $q->whereDate('payment_date', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('payment_date', '<=', $v))
            ->latest()
            ->paginate($request->per_page ?? 20);

        return response()->json($payments);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_type' => 'required|in:cash,bank,mobile_banking,check',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $payment = $this->paymentService->recordPayment($validated);
            return response()->json($payment->load('customer'), 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
