<?php

namespace App\Filament\Pages;

use App\Exports\PurchaseReportExport;
use App\Models\Purchase;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use UnitEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;


class PurchaseReport extends Page implements HasTable
{
    use InteractsWithTable;

    use HasPageShield;


    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Purchase Report';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.purchase-report';

    protected function table(Table $table): Table
    {
        return $table
            ->query(
                Purchase::query()->with(['supplier', 'warehouse'])
            )
            ->columns([
                TextColumn::make('invoice_no')
                    ->label('Invoice No')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('supplier.name')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('warehouse.name')
                    ->label('Warehouse')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('purchase_date')
                    ->label('Purchase Date')
                    ->dateTime('d M Y')
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('due_amount')
                    ->label('Due')
                    ->money('IDR')
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'success')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                    }),
            ])
            ->filters([
                SelectFilter::make('supplier_id')
                    ->label('Supplier')
                    ->options(Supplier::pluck('name', 'id'))
                    ->placeholder('All Supplier'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                    ]),
                Filter::make('date_range')
                    ->schema([
                        \Filament\Forms\Components\DatePicker::make('from_date')
                            ->label('From Date'),
                        \Filament\Forms\Components\DatePicker::make('to_date')
                            ->label('To Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from_date'], fn ($q) => $q->whereDate('purchase_date', '>=', $data['from_date']))
                            ->when($data['to_date'], fn ($q) => $q->whereDate('purchase_date', '<=', $data['to_date']));
                    }),
            ])
            ->defaultSort('purchase_date','desc');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function() {
                    $filters = $this->getTableFiltersForm()->getState();
                    return Excel::download(
                        new PurchaseReportExport(
                            supplierId: filled($filters['supplier_id']['value'] ?? null) ? (int) $filters['supplier_id']['value'] : null,
                            status: filled($filters['status']['value'] ?? null) ? $filters['status']['value'] : null,
                            fromDate: $filters['date_range']['from_date'] ?? null,
                            toDate: $filters['date_range']['to_date'] ?? null,
                        ), 'purchase_report.xlsx'
                    );
                }),
            Action::make('exportPDF')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function() {
                    $purchases = $this->getFilteredTableQuery()->get();

                    $pdf = PDF::loadView('pdf.purchase-report', ['purchases' => $purchases]);

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        'purchase-report-' . now()->format('Y-m-d') . '.pdf'
                    );

                })
        ];
    }
}
