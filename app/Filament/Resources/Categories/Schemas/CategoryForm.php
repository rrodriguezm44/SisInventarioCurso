<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informacion de la categoria')
                ->description('Configure los detalle de su categoria')
                ->collapsible()
                ->icon('heroicon-o-tag')
                ->columns(2)
                    ->schema(static::create()),
            ]);
    }

    public static function create(): array
    {
        return [
            TextInput::make('name')
                ->label('Nombre')
                ->placeholder('Ej: Categoria 1')
                ->required(),
            TextInput::make('summary')
                ->label('Resumen')
                ->placeholder('Ej: Resumen de la categoria')
                ->nullable(),
        ];
    }
}
