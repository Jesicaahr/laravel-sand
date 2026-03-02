<?php

namespace App\Filament\Resources\CustomerFyis\Pages;

use App\Filament\Resources\CustomerFyis\CustomerFyiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCustomerFyis extends ListRecords
{
    protected static string $resource = CustomerFyiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
