<?php

namespace App\Modules\Inventory\Repositories;

use App\Models\Product;
use App\Modules\Shared\Repositories\BaseRepository;

class ProductRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Product());
    }

    public function getLowStock(): iterable
    {
        return $this->model->lowStock()->active()->with('category')->get();
    }

    public function getOutOfStock(): iterable
    {
        return $this->model->outOfStock()->active()->get();
    }

    public function searchBySkuOrName(string $query): iterable
    {
        return $this->model->active()
            ->where('name', 'like', "%{$query}%")
            ->orWhere('sku', 'like', "%{$query}%")
            ->orWhere('barcode', 'like', "%{$query}%")
            ->get();
    }

    public function getStockValueByCategory(): iterable
    {
        return $this->model->active()
            ->selectRaw('category_id, SUM(current_stock * cost_price) as total_value, COUNT(*) as product_count')
            ->groupBy('category_id')
            ->with('category')
            ->get();
    }
}
