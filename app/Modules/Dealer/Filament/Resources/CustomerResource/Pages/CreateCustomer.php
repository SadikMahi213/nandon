<?php

namespace App\Modules\Dealer\Filament\Resources\CustomerResource\Pages;

use App\Modules\Dealer\Filament\Resources\CustomerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;
}
