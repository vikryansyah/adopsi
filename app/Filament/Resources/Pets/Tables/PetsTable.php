<?php

namespace App\Filament\Resources\Pets\Tables;

use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction; // Pastikan ini ada
use Filament\Tables\Actions\ViewAction; // Pastikan ini ada
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->circular(),

                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('species')
                    ->label('Jenis')
                    ->badge(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'available' => 'success',
                        'adopted' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                // 1. Filter berdasarkan Jenis Hewan
                SelectFilter::make('species')
                    ->label('Jenis Hewan')
                    ->options([
                        'Kucing' => 'Kucing',
                        'Anjing' => 'Anjing',
                    ]),

                // 2. Filter berdasarkan Status Adopsi
                SelectFilter::make('status')
                    ->label('Status Adopsi')
                    ->options([
                        'available' => 'Tersedia',
                        'adopted' => 'Sudah Diadopsi',
                    ]),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}