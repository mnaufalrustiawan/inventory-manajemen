<?php

namespace App\Filament\Resources\StockAdjustments\Tables;

use App\Models\Product;
use App\Models\Warehouse;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StockAdjustmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('warehouse.name')
                    ->label('Warehouse')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'add' => 'Added',
                        'subtract' => 'Subtracted',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'add' => 'success',
                        'subtract' => 'danger',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'add' => 'heroicon-o-plus-circle',
                        'subtract' => 'heroicon-o-minus-circle',
                    }),
                TextColumn::make('quantity')
                    ->label('Quantity')
                    ->sortable(),
                TextColumn::make('reason')
                    ->label('Reason')
                    ->limit(40)
                    ->searchable(),
                TextColumn::make('adjustedBy.name')
                    ->label('Adjusted By')
                    ->default('-'),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d M Y h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('product_id')
                    ->label('Product')
                    ->options(Product::pluck('name', 'id'))
                    ->placeholder('All Products'),
                SelectFilter::make('warehouse_id')
                    ->label('Warehouse')
                    ->options(Warehouse::pluck('name', 'id'))
                    ->placeholder('All Warehouses'),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkactions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
