<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class MonthlySalesChart extends ChartWidget
{
    use HasWidgetShield;

    protected ?string $heading = 'Monthly Sales Chart';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++){
            $monthlyTotals[] = Sale::whereYear('sale_date', now()->year)
                ->whereMonth('sale_date', $month)
                ->sum('total_amount');
        }
        return [
            'datasets' => [
                [
                    'label' => 'Sales (Rp)',
                    'data' => $monthlyTotals,
                    'borderColor' => '#1D9E75',
                    'backgroundColor' => 'rgba(29, 158, 117, 0.1)',
                    'fill' => true,
                ],
            ],                                    // ← datasets DITUTUP di sini
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
