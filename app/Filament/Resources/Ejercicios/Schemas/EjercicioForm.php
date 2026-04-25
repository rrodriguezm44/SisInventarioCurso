<?php

namespace App\Filament\Resources\Ejercicios\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class EjercicioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        ->columns(1)
            ->components([
                Section::make('Carrito')
                    ->columns(1)
                    ->schema([
                        Repeater::make('Miembros')
                            ->columns(3)
                            ->reactive()
                            ->schema([
                                TextInput::make('precio')
                                    ->label('Precio')
                                    ->prefix('$')
                                    ->numeric()
                                    ->reactive()
                                    ->afterStateUpdated(function($state,Set $set,Get $get){
                                        $set('sub_total', (($get('cantidad') ?? 0) * ($state ?? 0)));
                                    }),
                                TextInput::make('cantidad')
                                    ->label('Cantidad')
                                    ->numeric()
                                    ->reactive()
                                    ->afterStateUpdated(function($state,Set $set,Get $get){
                                        $set('sub_total', (($get('precio') ?? 0) * ($state ?? 0)));
                                    }),

                                TextInput::make('sub_total')
                                    
                            ])
                            ->afterStateUpdated(function(Set $set, Get $get){
                                $total = collect($get('Miembros'))
                                        ->sum(fn ($miembro) => $miembro['sub_total'] ?? 0);
                                $set('total', $total);
                                       
                                
                            })
                            
                    ]),
                    TextInput::make('total')
            ]);
    }
}
