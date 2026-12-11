<?php

namespace App\Filament\Resources\Paslons\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaslonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor')
                    ->label('No')
                    ->sortable(),
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('nama')
                    ->label('Nama'),
            ])
            ->defaultSort('nomor')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}