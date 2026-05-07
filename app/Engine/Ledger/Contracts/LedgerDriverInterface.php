<?php

namespace App\Engine\Ledger\Contracts;

use App\Models\InventoryLedger;

interface LedgerDriverInterface
{
    public function record(array $data): InventoryLedger;
    public function getBalance(int $productId, ?int $warehouseId = null): float;
    public function getBatchBalance(int $batchId): float;
    public function getMovementHistory(int $productId, array $filters = []): iterable;
    public function reverseEntry(int $ledgerId): InventoryLedger;
    public function validateMovement(array $data): bool;
}
