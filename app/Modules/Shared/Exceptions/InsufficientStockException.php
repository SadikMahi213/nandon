<?php

namespace App\Modules\Shared\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(string $productName = '', float $available = 0, float $requested = 0)
    {
        $message = "Insufficient stock for {$productName}. Available: {$available}, Requested: {$requested}";
        parent::__construct($message, 422);
    }
}
