<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Resources\Categories\Schemas\CategoryForm;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informacion del Producto')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_active')
                            ->columnSpan(3)
                            ->label('Activo?')
                            ->required()
                            ->default(true),
                        TextInput::make('code')
                            ->label('Código')
                            ->placeholder('Ej: PROD-001')
                            ->required()
                            ->alphaDash(),
                        TextInput::make('name')
                            ->label('Nombre')
                            ->placeholder('Ej: Producto 1')
                            ->required(),
                        TextInput::make('summary')
                            ->label('Resumen')
                            ->placeholder('Resumen del producto')
                            ->required(),
                        TextInput::make('price')
                            ->label('Precio')
                            ->placeholder('Ej: 10.00')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('$')
                            ->step(0.01),
                        Select::make('category_id')
                            ->label('Crear nueva Categoría')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm(CategoryForm::create())
                            ->createOptionModalHeading('Crear nueva categoría')
                    ]),
                Section::make('Imagen del Producto')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Imagen')
                            ->disk('public')
                            ->directory('products')
                            ->image()
                            ->acceptedFileTypes(['image/*'])
                            ->required()
                            ->maxSize(2048)
                    ]),
                Section::make('Descripcion Detallada')
                ->schema([
                    RichEditor::make('description')
                    ->label('Descripcion')
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                    ])
                    ->required()
                    ->helperText('Ingrese la descripción detallada del producto')
                ])
            ]);
    }
}
