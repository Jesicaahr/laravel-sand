<?php

namespace App\Filament\Resources\CustomerFyis\Pages;

use App\Filament\Resources\CustomerFyis\CustomerFyiResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCustomerFyi extends ViewRecord
{
    protected static string $resource = CustomerFyiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
