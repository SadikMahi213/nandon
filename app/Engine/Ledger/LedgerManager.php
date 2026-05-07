<?php

namespace App\Engine\Ledger;

use App\Engine\Ledger\Contracts\LedgerDriverInterface;
use App\Engine\Ledger\Drivers\DatabaseLedgerDriver;
use App\Models\InventoryLedger;
use App\Modules\Shared\Contracts\Ledgerable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LedgerManager
{
    private static ?LedgerManager $instance = null;
    private LedgerDriverInterface $driver;

    public function __construct(?LedgerDriverInterface $driver = null)
    {
        $this->driver = $driver ?? new DatabaseLedgerDriver();
    }

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function driver(?LedgerDriverInterface $driver = null): self
    {
        if ($driver) {
            $this->driver = $driver;
        }
        return $this;
    }

    public function recordFrom(Ledgerable $ledgerable): InventoryLedger
    {
        return $this->driver->record([
            'company_id' => $ledgerable->getCompanyId() ?? Auth::user()?->company_id,
            'product_id' => $ledgerable->getProductId(),
            'batch_id' => $ledgerable->getBatchId(),
            'warehouse_id' => $ledgerable->getWarehouseId(),
            'voucher_type' => $ledgerable->getStockMovementType()->value,
            'voucher_number' => $ledgerable->getVoucherNumber(),
            'reference_type' => $ledgerable->getReferenceType(),
            'reference_id' => $ledgerable->getReferenceId(),
            'movement_type' => $ledgerable->getStockMovementType()->direction(),
            'quantity' => $ledgerable->getQuantity(),
            'unit_price' => $ledgerable->getUnitPrice() ?? 0,
            'total_price' => ($ledgerable->getUnitPrice() ?? 0) * $ledgerable->getQuantity(),
            'batch_number' => $ledgerable->getBatchNumber(),
            'description' => $ledgerable->getDescription(),
            'created_by' => Auth::id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function getBalance(int $productId, ?int $warehouseId = null): float
    {
        return $this->driver->getBalance($productId, $warehouseId);
    }

    public function reverseEntry(int $ledgerId): InventoryLedger
    {
        return $this->driver->reverseEntry($ledgerId);
    }

    public function getHistory(int $productId, array $filters = []): iterable
    {
        return $this->driver->getMovementHistory($productId, $filters);
    }
}
