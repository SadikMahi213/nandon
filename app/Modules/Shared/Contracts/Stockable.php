<?php

namespace App\Modules\Shared\Contracts;

interface Stockable
{
    public function getStockableId(): int;
    public function getStockableType(): string;
    public function getCurrentStock(): float;
    public function hasSufficientStock(float $quantity): bool;
    public function getStockUnit(): string;
    public function getMinimumStock(): float;
    public function getMaximumStock(): ?float;
    public function isStockAlert(): bool;
}
