<?php

namespace App\Modules\DuePayment\Filament\Resources\PaymentResource\Pages;

use App\Modules\DuePayment\Filament\Resources\PaymentResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;
}
