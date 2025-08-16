<?php

namespace App\Filament\Resources\Alimentos\Schemas;

use App\Models\Lote;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AlimentoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('fecha')
                    ->label('Fecha')
                    ->required(),
                Select::make('lote_id')
                    ->label('Lote')
                    ->options(Lote::all()->pluck('nombre', 'id'))
                    ->required(),
                TextInput::make('weight')
                    ->label('Peso (kg)')
                    ->numeric()
                    ->required(),
                Select::make('tipo_alimento')
                    ->label('Tipo de Alimento')
                    ->options([
                        'levante' => 'Levante',
                        'engorde' => 'Engorde',
                    ])
                    ->required(),          
                TextInput::make('consumed_food')
                    ->label('Alimento Consumido (kg)')
                    ->numeric()
                    ->required(),
                Textarea::make('observaciones')
                    ->label('Observaciones'),
            ]);
    }
}
