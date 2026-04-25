<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Correo Electrónico')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Teléfono')

                    ->searchable(),
                TextColumn::make('nit')
                    ->label('NIT')
                    ->searchable(),
                IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                ->slideOver()
                ->iconButton(),
                DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('¿Estas seguro de Eliminar cliente?')
                ->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
            // ->headerActions([
            //     FilamentExportHeaderAction::make('exportar excel')
            //         ->label('Exportar Excel')
            //         ->filename('clientes')
            //         ->timeFormat('d-m-Y H:i:s')
            //         ->defaultFormat('xlsx')
            //         ->icon('heroicon-o-table-cells')
            //         ->color('success'),
            // ]);
            
    }
}
