<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Exports\StockReportExport;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Warehouse;
use Barryvdh\DomPDF\Facade\Pdf;
use BackedEnum;
use Filament\Actions\Action;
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



class StockReport extends Page implements HasTable
{
    use InteractsWithTable;

    use HasPageShield;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Stock Report';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.stock-report';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Stock::query()->with(['product', 'warehouse'])
            )
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('product.sku')
                    ->label('SKU')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('warehouse.name')
                    ->label('Warehouse')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quantity')
                    ->label('Quantity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('product_id')
                    ->label('Product')
                    ->options(Product::pluck('name', 'id'))
                    ->placeholder('All Product'),
                SelectFilter::make('warehouse_id')
                    ->label('Warehouse')
                    ->options(Warehouse::pluck('name','id'))
                    ->placeholder('All Warehouse'),
                Filter::make('date_range')
                    ->schema([
                        \Filament\Forms\Components\DatePicker::make('from_date')
                            ->label('From Date'),
                        \Filament\Forms\Components\DatePicker::make('to_date')
                            ->label('To Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from_date'], fn ($q) => $q->whereDate('updated_at', '>=', $data['from_date']))
                            ->when($data['to_date'], fn ($q) => $q->whereDate('updated_at', '<=', $data['to_date']));
                    }),
            ])
            ->defaultSort('updated_at','desc');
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
                        new StockReportExport(
                            productId: $filters['product_id']['value'] ?? null,
                            warehouseId: $filters['warehouse_id']['value'] ?? null,
                            fromDate: $filters['date_range']['from_date'] ?? null,
                            toDate: $filters['date_range']['to_date'] ?? null,
                        ),
                        'stock-report-' . now()->format('Y-m-d') . '.xlsx'
                    );
                }),
            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function() {
                    $stocks = $this->getFilteredTableQuery()->get();

                    $pdf = PDF::loadView('pdf.stock-report', ['stocks' => $stocks]);

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        'stock-report-' . now()->format('Y-m-d') . '.pdf'
                    );
                })
        ];
    }
}
