<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;


class TransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->weight('bold')
                    ->icon(Heroicon::User),
                TextEntry::make('category.name')
                    ->label('Category')
                    ->badge(),
                TextEntry::make('account.name')
                    ->label('Nama Kas / Rekening')
                    ->numeric()
                    ->icon(Heroicon::Banknotes)
                    ->iconColor('primary'),
                TextEntry::make('transaction_code'),
                TextEntry::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'reviewing' => 'warning',
                        'income' => 'success',
                        'expense' => 'danger',
                    }),
                TextEntry::make('amount')
                    ->numeric()
                    ->prefix('Rp '),
                TextEntry::make('interest_rate')
                    ->numeric()
                    ->suffix(' %'),
                TextEntry::make('interest_amount')
                    ->numeric()
                    ->prefix('Rp '),
                TextEntry::make('total_amount')
                    ->numeric()
                    ->prefix('Rp '),
                TextEntry::make('transaction_date')
                    ->date('d F Y'),

                TextEntry::make('description'),
                TextEntry::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
                TextEntry::make('updated_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
            ]);
    }

   
}
