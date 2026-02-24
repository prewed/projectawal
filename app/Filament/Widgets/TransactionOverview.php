<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Transaction;

class TransactionOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {   
        $sinoman = Transaction::where('type', 'income')
            ->whereHas('category', function ($query) {
                $query->where('name', 'Pemasukan sinoman');
            })
            ->sum('amount');

        $peminjaman = Transaction::whereHas('category', function ($query) {
                $query->where('name', 'peminjaman dana');
            })
            ->sum('amount');

        $pengembalian = Transaction::where('type', 'income')
            ->whereHas('category', function ($query) {
                $query->where('name', 'pengembalian dana');
            })
            ->sum('amount');


        return [
            Stat::make('Pemasukan Sinoman', 'Rp ' . number_format($sinoman, 0, ',', '.'))
                ->description('Total pemasukan sinoman')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Peminjaman Dana', 'Rp ' . number_format($peminjaman, 0, ',', '.'))
                ->description('Total dana dipinjam')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make('Pengembalian Dana', 'Rp ' . number_format($pengembalian, 0, ',', '.'))
                ->description('Total dana kembali')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
        ];
    }

    public static function canView(): bool
    {
        return request()->routeIs('filament.admin.resources.transactions.*');
    }
}
