<?php

namespace App\Exports;

use App\Models\Stock;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockReportExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected ?int $productId = null,
        protected ?int $warehouseId = null,
        protected ?string $fromDate = null,
        protected ?string $toDate = null,
    ) {}
    public function collection(): Collection
    {
        return Stock::query()
            ->with(['product', 'warehouse'])
            ->when($this->productId, fn ($query) => $query->where('product_id', $this->productId))
            ->when($this->warehouseId, fn ($query) => $query->where('warehouse_id', $this->warehouseId))
            ->when($this->fromDate, fn ($query) => $query->whereDate('updated_at', '>=', $this->fromDate))
            ->when($this->toDate, fn ($query) => $query->whereDate('updated_at', '<=', $this->toDate))
            ->get();
    }

    public function headings(): array 
    {
        return ['Product', 'SKU', 'Warehouse', 'Quantity', 'Last Update'];
    }
    public function map($stock): array
    {
        return [
            $stock->product?->name ?? 'Unknown',
            $stock->product?->sku ?? '-',
            $stock->warehouse?->name ?? 'Unknown',
            $stock->quantity,
            $stock->updated_at->format('d M Y, h:i A'),
        ];
    }
}
