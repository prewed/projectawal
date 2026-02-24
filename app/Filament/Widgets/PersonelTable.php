<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Personel;
use Filament\Support\Icons\Heroicon;
use App\Models\User;

class PersonelTable extends TableWidget
{
    protected static ?string $heading = 'Daftar Personel';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Personel::query())
            ->defaultSort('created_at', 'desc')

            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('No HP')
                    ->icon(Heroicon::Phone),

                Tables\Columns\TextColumn::make('address')
                    ->label('Alamat')
                    ->icon(Heroicon::BuildingOffice),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->date('d M Y')
                    ->sortable(),
            ]);

            // 🔥 INI YANG PENTING
            
    }
}