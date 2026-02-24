<?php

namespace App\Filament\Resources\Accounts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AccountInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Accounts Name')
                    ->weight('bold')
                    ->icon(Heroicon::Wallet),
                IconEntry::make('is_active')
                    ->label('Active Status')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
                TextEntry::make('updated_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
            ]);
    }
}
