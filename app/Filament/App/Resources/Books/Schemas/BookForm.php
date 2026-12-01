<?php

namespace App\Filament\App\Resources\Books\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titel')
                    ->required(),
                TextInput::make('author')
                    ->label('Auteur')
                    ->required(),
                TextInput::make('price')
                    ->label('Prijs')
                    ->numeric()
                    ->prefix('€')
                    ->required(),
                DatePicker::make('published_at')
                    ->label('Publicatiedatum')
                    ->required(),
            ]);
    }
}
