<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Transaction;


class DashboardOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {   
        $totalMasuk = Transaction::where('type', 'income')
            ->sum('amount');

        $totalKeluar = Transaction::where('type', 'expense')
            ->sum('amount');

        $saldo = $totalMasuk - $totalKeluar;

        return [
            Stat::make('Total Kas Masuk', 'Rp ' . number_format($totalMasuk, 0, ',', '.'))
                ->description('Akumulasi seluruh pemasukan')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Total Kas Keluar', 'Rp ' . number_format($totalKeluar, 0, ',', '.'))
                ->description('Akumulasi pengeluaran')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make('Saldo Saat Ini', 'Rp ' . number_format($saldo, 0, ',', '.'))
                ->description('Saldo kas berjalan')
                ->descriptionIcon('heroicon-m-wallet')
                ->color($saldo >= 0 ? 'primary' : 'danger'),
        ];
    }
}
