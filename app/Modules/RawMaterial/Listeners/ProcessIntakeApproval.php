<?php

namespace App\Modules\RawMaterial\Listeners;

use App\Modules\RawMaterial\Events\RawMaterialIntakeApproved;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class ProcessIntakeApproval
{
    public function handle(RawMaterialIntakeApproved $event): void
    {
        $intake = $event->intake;

        // Update product stock
        $product = Product::find($intake->product_id);
        if ($product) {
            $product->increment('current_stock', $intake->net_weight);
        }

        Log::info('Raw material intake approved', [
            'intake_number' => $intake->intake_number,
            'product' => $product?->name,
            'quantity' => $intake->net_weight,
        ]);
    }
}
