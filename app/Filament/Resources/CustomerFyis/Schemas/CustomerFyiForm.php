<?php

namespace App\Filament\Resources\CustomerFyis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerFyiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('whatsapp')
                    ->required()
                    ->numeric(),
                TextInput::make('domisili')
                    ->required(),
                TextInput::make('tahun_lahir')
                    ->required()
                    ->numeric(),
            ]);
    }
}
