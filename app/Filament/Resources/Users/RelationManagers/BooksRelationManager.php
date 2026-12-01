<?php

namespace App\Filament\Resources\Users\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BooksRelationManager extends RelationManager
{
    protected static string $relationship = 'books';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Titel')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('author')
                    ->label('Auteur')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('price')
                    ->label('Prijs')
                    ->money('EUR', locale: 'nl'),
                TextColumn::make('published_at')
                    ->label('Publicatiedatum')
                    ->date('d-m-Y')
                    ->searchable(),
            ]);
    }
}
