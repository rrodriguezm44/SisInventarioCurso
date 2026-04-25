<?php

namespace App\Filament\Resources\Inventories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InventoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        ->columns(1)
            ->components([
                Section::make('Informacion de inventarios')
                    ->columns(2)
                    ->components([
                        Select::make('product_id')
                            ->relationship('product', 'name')
                            ->label('Producto')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Selecciona un producto')
                            ->default(null),
                        Select::make('warehouse_id')
                            ->relationship('warehouse', 'name')
                            ->label('Almacén')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Selecciona un almacén')
                            ->default(null),
                        TextInput::make('quantity')
                            ->label('Cantidad en stock')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }
}
