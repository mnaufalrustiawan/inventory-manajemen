<?php

namespace App\Filament\Resources\Purchases\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'payments';

    public function isReadOnly(): bool
    {
        return false;
    }

    public static function paymentMethods(): array
    {
        return[
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'card' => 'Card',
        ];
    }



    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('amount')
                    ->numeric()
                    ->prefix('Rp. ')
                    ->minValue('1000')
                    ->maxValue(fn (?Model $record): float => (float) $this->getOwnerRecord()->fresh()->due_amount + (float) $record?->amount ?? 0)
                    ->required(),
                DatePicker::make('payment_date')
                    ->label('Payment Date')
                    ->default(now())
                    ->required(),
                Select::make('payment_method')
                    ->label('Payment Method')
                    ->options(self::paymentMethods())
                    ->default('cash')
                    ->required()
                    ->native(false),
                TextInput::make('reference_no')
                    ->label('Reference No')
                    ->placeholder('e.g. UPI transaction ID, cheque number')
                    ->maxLength(255),
                Textarea::make('note')
                    ->label('Note')
                    ->rows(2)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference_no')
            ->columns([
                TextColumn::make('payment_date')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('amount')
                    ->label('Amount')
                    ->money('IDR')
                    ->sortable()
                    ->summarize(
                        Sum::make()
                            ->label('Total Paid')
                            ->money('IDR')
                    ),
                TextColumn::make('payment_method')
                    ->label('Method')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::paymentMethods()[$state] ?? ucfirst($state))
                    ->color('info'),
                TextColumn::make('reference_no')
                    ->label('Reference No')
                    ->default('-'),
                TextColumn::make('note')
                    ->label('Note')
                    ->limit(30)
                    ->default('-'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Payment'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('payment_date', 'desc');
    }
}
