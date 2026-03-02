<?php

namespace App\Filament\Resources\CustomerFyis;

use App\Filament\Resources\CustomerFyis\Pages\CreateCustomerFyi;
use App\Filament\Resources\CustomerFyis\Pages\EditCustomerFyi;
use App\Filament\Resources\CustomerFyis\Pages\ListCustomerFyis;
use App\Filament\Resources\CustomerFyis\Pages\ViewCustomerFyi;
use App\Filament\Resources\CustomerFyis\Schemas\CustomerFyiForm;
use App\Filament\Resources\CustomerFyis\Schemas\CustomerFyiInfolist;
use App\Filament\Resources\CustomerFyis\Tables\CustomerFyisTable;
use App\Models\CustomerFyi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CustomerFyiResource extends Resource
{
    protected static ?string $model = CustomerFyi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'CustomerFyi';

    public static function form(Schema $schema): Schema
    {
        return CustomerFyiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CustomerFyiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomerFyisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCustomerFyis::route('/'),
            'create' => CreateCustomerFyi::route('/create'),
            'view' => ViewCustomerFyi::route('/{record}'),
            'edit' => EditCustomerFyi::route('/{record}/edit'),
        ];
    }
}
