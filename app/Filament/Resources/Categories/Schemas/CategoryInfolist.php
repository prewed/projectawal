<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\IconEntry;
use Filament\Support\Icons\Heroicon;


class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->weight('bold'),
                TextEntry::make('type')
                    ->badge()
                    ->icon(fn (string $state) =>
                        $state === 'income'
                            ? Heroicon::ArrowTrendingUp
                            : Heroicon::ArrowTrendingDown
                    )
                    ->color(fn (string $state) =>
                        $state === 'income'
                            ? 'success'
                            : 'danger'
                    )
                    ->formatStateUsing(fn (string $state) => strtoupper($state)),
                TextEntry::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
                TextEntry::make('updated_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
            ]);
    }
}
