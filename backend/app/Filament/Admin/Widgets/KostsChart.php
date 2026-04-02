<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Kost;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class KostsChart extends ChartWidget
{
    protected ?string $heading = 'Kosts Registration Trend';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // Simple mock since Trend might not be installed, but I'll use raw Query
        $data = Kost::selectRaw('COUNT(*) as count, extract(month from created_at) as month')
            ->whereYear('created_at', date('Y'))
            ->groupByRaw('extract(month from created_at)')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Fill missing months
        $counts = [];
        for ($i = 1; $i <= 12; $i++) {
            $counts[] = $data[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Kosts created',
                    'data' => $counts,
                    'backgroundColor' => '#FF6B35',
                    'borderColor' => '#FF6B35',
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
