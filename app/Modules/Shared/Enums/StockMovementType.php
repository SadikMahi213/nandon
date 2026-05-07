<?php

namespace App\Modules\Shared\Enums;

enum StockMovementType: string
{
    case PURCHASE = 'purchase';
    case PROCESSING_INPUT = 'processing_input';
    case PROCESSING_OUTPUT = 'processing_output';
    case SALE = 'sale';
    case DELIVERY = 'delivery';
    case RETURN = 'return';
    case WASTAGE = 'wastage';
    case ADJUSTMENT = 'adjustment';
    case TRANSFER = 'transfer';
    case CANCELLATION = 'cancellation';

    public function label(): string
    {
        return match ($this) {
            self::PURCHASE => 'Purchase Intake',
            self::PROCESSING_INPUT => 'Processing Input',
            self::PROCESSING_OUTPUT => 'Processing Output',
            self::SALE => 'Sale',
            self::DELIVERY => 'Delivery',
            self::RETURN => 'Return',
            self::WASTAGE => 'Wastage',
            self::ADJUSTMENT => 'Adjustment',
            self::TRANSFER => 'Transfer',
            self::CANCELLATION => 'Cancellation',
        };
    }

    public function direction(): string
    {
        return match ($this) {
            self::PURCHASE, self::PROCESSING_OUTPUT, self::RETURN, self::CANCELLATION => 'in',
            self::PROCESSING_INPUT, self::SALE, self::DELIVERY, self::WASTAGE, self::ADJUSTMENT, self::TRANSFER => 'out',
        };
    }
}
