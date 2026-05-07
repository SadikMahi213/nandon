<?php

namespace App\Modules\Report\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Wastage;
use App\Models\RawMaterialIntake;
use App\Models\ProcessingBatch;
use App\Models\InventoryLedger;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getDailySummary(string $date = null): array
    {
        $date = $date ?? today()->toDateString();

        return [
            'date' => $date,
            'total_intakes' => RawMaterialIntake::whereDate('created_at', $date)->count(),
            'total_intake_weight' => RawMaterialIntake::whereDate('created_at', $date)->sum('net_weight'),
            'total_orders' => Order::whereDate('created_at', $date)->count(),
            'total_order_value' => Order::whereDate('created_at', $date)->sum('total'),
            'total_deliveries' => \App\Models\Delivery::whereDate('created_at', $date)->count(),
            'total_delivery_value' => \App\Models\Delivery::whereDate('created_at', $date)->sum('total_amount'),
            'total_collections' => Payment::whereDate('payment_date', $date)->where('status', 'approved')->sum('amount'),
            'total_wastage' => Wastage::whereDate('created_at', $date)->where('status', 'approved')->sum('quantity'),
            'total_processing' => ProcessingBatch::whereDate('created_at', $date)->count(),
        ];
    }

    public function getStockReport(): array
    {
        $products = Product::active()->with('category')->get();
        return [
            'total_products' => $products->count(),
            'total_stock_value' => $products->sum(fn($p) => $p->current_stock * $p->cost_price),
            'low_stock_products' => $products->filter(fn($p) => $p->isLowStock())->values(),
            'out_of_stock_products' => $products->filter(fn($p) => $p->isOutOfStock())->values(),
            'products' => $products,
        ];
    }

    public function getDealerDueReport(): array
    {
        $dealers = Customer::where('total_due', '>', 0)
            ->where('is_active', true)
            ->orderByDesc('total_due')
            ->get();

        return [
            'total_due' => $dealers->sum('total_due'),
            'total_dealers_with_due' => $dealers->count(),
            'dealers' => $dealers,
        ];
    }

    public function getProcessingYieldReport(string $from = null, string $to = null): array
    {
        $query = ProcessingBatch::where('status', 'completed');
        if ($from && $to) {
            $query->whereBetween('completed_at', [$from, $to]);
        }

        $batches = $query->get();

        return [
            'total_batches' => $batches->count(),
            'avg_yield' => $batches->avg('yield_percentage'),
            'total_input' => $batches->sum('input_quantity'),
            'total_output' => $batches->sum('output_quantity'),
            'total_wastage' => $batches->sum('wastage_quantity'),
            'batches' => $batches,
        ];
    }

    public function getWastageReport(string $from = null, string $to = null): array
    {
        $query = Wastage::where('status', 'approved');
        if ($from && $to) {
            $query->whereBetween('created_at', [$from, $to]);
        }

        $wastages = $query->with(['product', 'warehouse'])->get();

        return [
            'total_wastage' => $wastages->sum('quantity'),
            'total_loss' => $wastages->sum('estimated_loss'),
            'by_type' => $wastages->groupBy('wastage_type')->map(fn($g) => [
                'count' => $g->count(),
                'quantity' => $g->sum('quantity'),
                'loss' => $g->sum('estimated_loss'),
            ]),
            'wastages' => $wastages,
        ];
    }

    public function getFinancialReport(string $from, string $to): array
    {
        return [
            'total_sales' => Order::whereBetween('created_at', [$from, $to])
                ->whereIn('status', ['delivered', 'partially_delivered'])
                ->sum('total'),
            'total_collections' => Payment::whereBetween('payment_date', [$from, $to])
                ->where('status', 'approved')
                ->sum('amount'),
            'total_wastage_loss' => Wastage::whereBetween('created_at', [$from, $to])
                ->where('status', 'approved')
                ->sum('estimated_loss'),
            'total_intake_cost' => RawMaterialIntake::whereBetween('created_at', [$from, $to])
                ->sum('total_amount'),
            'outstanding_due' => Customer::sum('total_due'),
            'stock_value' => Product::select(DB::raw('SUM(current_stock * cost_price) as value'))->first()->value ?? 0,
        ];
    }
}
