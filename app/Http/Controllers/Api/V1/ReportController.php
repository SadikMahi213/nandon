<?php

namespace App\Http\Controllers\Api\V1;

use App\Modules\Report\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function daily(Request $request): JsonResponse
    {
        $date = $request->date ?? today()->toDateString();
        return response()->json($this->reportService->getDailySummary($date));
    }

    public function financial(Request $request): JsonResponse
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to = $request->to ?? now()->toDateString();
        return response()->json($this->reportService->getFinancialReport($from, $to));
    }

    public function stock(Request $request): JsonResponse
    {
        return response()->json($this->reportService->getStockReport());
    }
}
