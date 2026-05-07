<?php

namespace App\Modules\Shared\Exceptions;

use Exception;

class InvalidStockMovementException extends Exception
{
    public function __construct(string $message = 'Invalid stock movement operation')
    {
        parent::__construct($message, 422);
    }
}
