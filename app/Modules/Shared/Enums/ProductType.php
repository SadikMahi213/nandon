<?php

namespace App\Modules\Shared\Enums;

enum ProductType: string
{
    case RAW_CHICKEN = 'raw_chicken';
    case PROCESSED_CHICKEN = 'processed_chicken';
    case FROZEN_PRODUCT = 'frozen_product';
    case PACKAGED_GOODS = 'packaged_goods';
    case BY_PRODUCT = 'by_product';
    case WASTE = 'waste';

    public function label(): string
    {
        return match ($this) {
            self::RAW_CHICKEN => 'Raw Chicken',
            self::PROCESSED_CHICKEN => 'Processed Chicken',
            self::FROZEN_PRODUCT => 'Frozen Product',
            self::PACKAGED_GOODS => 'Packaged Goods',
            self::BY_PRODUCT => 'By-Product',
            self::WASTE => 'Waste',
        };
    }
}
