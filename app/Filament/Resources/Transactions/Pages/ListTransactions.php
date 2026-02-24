<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Transaction;
use App\Filament\Widgets\TransactionOverview;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            Action::make('export_pdf')
                ->label('Export PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function () {

                    $transactions = $this->getFilteredTableQuery()
                        ->with('category')
                        ->get();

                    $pdf = Pdf::loadView('pdf.transactions', [
                        'transactions' => $transactions,
                    ])->setPaper('a4', 'landscape');

                    return response()->streamDownload(
                        fn () => print($pdf->output()),
                        'laporan-transaksi.pdf'
                    );
                }),
        ];

        
    }

    protected function getFooterWidgets(): array
    {
        return [
            TransactionOverview::class,
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All')
                ->badge(Transaction::count()),

            'income' => Tab::make('Income')
                ->modifyQueryUsing(fn (Builder $query) =>
                    $query->where('type', 'income')
                )
                ->badge(Transaction::where('type', 'income')->count()),

            'expense' => Tab::make('Expense')
                ->modifyQueryUsing(fn (Builder $query) =>
                    $query->where('type', 'expense')
                )
                ->badge(Transaction::where('type', 'expense')->count()),
        ];
    }
}
