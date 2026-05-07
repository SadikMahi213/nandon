<?php

namespace App\Modules\Shared\Contracts;

use App\Modules\Shared\Enums\StockMovementType;

interface Ledgerable
{
    public function getLedgerIdentifier(): string;
    public function getStockMovementType(): StockMovementType;
    public function getProductId(): int;
    public function getQuantity(): float;
    public function getUnitPrice(): ?float;
    public function getReferenceId(): ?int;
    public function getReferenceType(): ?string;
    public function getDescription(): ?string;
    public function getWarehouseId(): ?int;
    public function getBatchNumber(): ?string;
}
