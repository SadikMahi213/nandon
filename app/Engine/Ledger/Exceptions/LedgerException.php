<?php

namespace App\Engine\Ledger\Exceptions;

use Exception;

class LedgerException extends Exception
{
    public function __construct(string $message = 'Ledger operation failed', int $code = 422)
    {
        parent::__construct($message, $code);
    }
}
