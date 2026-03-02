<?php

namespace App\Filament\Resources\CustomerFyis\Pages;

use App\Filament\Resources\CustomerFyis\CustomerFyiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCustomerFyi extends EditRecord
{
    protected static string $resource = CustomerFyiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
