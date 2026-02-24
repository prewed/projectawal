<?php

namespace App\Filament\Resources\Personels\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Infolists\Components\ImageEntry;


class PersonelInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('photo')
                    ->disk('public')
                    ->height(150)
                    ->circular(),
                TextEntry::make('user.name')
                    ->weight('bold'),
                TextEntry::make('gender')
                    ->badge(),
                TextEntry::make('phone')
                    ->icon(Heroicon::PhoneArrowDownLeft),
                TextEntry::make('address'),
                IconEntry::make('is_active')
                    ->label('Status Personel')
                    ->boolean(),
                TextEntry::make('join_at')
                    ->date('d F Y'),
                TextEntry::make('created_at')
                   ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
                TextEntry::make('updated_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta'),
            ]);
    }
}
