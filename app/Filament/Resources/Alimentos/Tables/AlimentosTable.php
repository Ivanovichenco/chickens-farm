<?php

namespace App\Filament\Resources\Alimentos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class AlimentosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fecha'),
                TextColumn::make('lote.nombre')->label('Lote'),
                TextColumn::make('weight')->label('Weight (kg)'),
                TextColumn::make('tipo_alimento')->label('Tipo de Alimento'),
                TextColumn::make('consumed_food')->label('Alimento Consumido'),
                TextColumn::make('observaciones')->label('Observaciones'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
