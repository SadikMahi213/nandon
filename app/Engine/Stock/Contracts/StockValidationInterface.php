<?php

namespace App\Engine\Stock\Contracts;

interface StockValidationInterface
{
    public function validateDeduction(int $productId, float $quantity, ?int $warehouseId = null): bool;
    public function validateAddition(int $productId, float $quantity, ?int $warehouseId = null): bool;
    public function validateTransfer(int $productId, float $quantity, int $fromWarehouse, int $toWarehouse): bool;
}
