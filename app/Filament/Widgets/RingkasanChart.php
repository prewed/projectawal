<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Transaction;
use Carbon\Carbon;


class RingkasanChart extends ChartWidget
{
    protected ?string $heading = 'Pemasukan vs Pengeluaran';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {   
         $months = collect(range(0, 5))
            ->map(fn ($i) => Carbon::now()->subMonths(5 - $i));

        $labels = $months->map(fn ($month) => $month->format('M'))->toArray();

        $incomeData = [];
        $expenseData = [];
        $balanceData = [];

        $runningBalance = 0;

        foreach ($months as $month) {
            $income = Transaction::where('type', 'income')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');

            $expense = Transaction::where('type', 'expense')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');

            $runningBalance += ($income - $expense);

            $incomeData[] = $income;
            $expenseData[] = $expense;
            $balanceData[] = $runningBalance;
        }
        return [
            'datasets' => [
                [
                    'type' => 'bar',
                    'label' => 'Pemasukan',
                    'data' => $incomeData,
                    'backgroundColor' => '#166534',
                    'borderRadius' => 8,
                    'barThickness' => 28,
                ],
                [
                    'type' => 'bar',
                    'label' => 'Pengeluaran',
                    'data' => $expenseData,
                    'backgroundColor' => '#DC2626',
                    'borderRadius' => 8,
                    'barThickness' => 28,
                ],
                [
                    'type' => 'line',
                    'label' => 'Saldo',
                    'data' => $balanceData,
                    'borderColor' => '#2563EB',
                    'backgroundColor' => '#2563EB',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'y' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}
