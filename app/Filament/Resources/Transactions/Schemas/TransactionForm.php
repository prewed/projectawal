<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Select;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;


class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->required()
                    ->label('Name')
                    ->relationship('user', 'name')
                    ->default(fn () => Auth::id())
                    ->disabled(fn () => Auth::user()?->role === 'anggota'),
                Select::make('category_id')
                    ->required()
                    ->relationship('category', 'name')
                    ->label('Category'),
                Select::make('account_id')
                    ->required()
                    ->relationship('account', 'name')
                    ->label('Account Kas'),
                
                TextInput::make('transaction_code')
                    ->disabled()
                    ->dehydrated(false),
                Select::make('type')
                    ->options(['income' => 'Income', 'expense' => 'Expense'])
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $amount = (float) $get('amount');
                        $rate = (float) $get('interest_rate');

                        $interest = ($amount * $rate) / 100;
                        $total = $amount + $interest;

                        $set('interest_amount', $interest);
                        $set('total_amount', $total);
                    }),
                TextInput::make('interest_rate')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $amount = (float) $get('amount');
                        $rate = (float) $get('interest_rate');

                        $interest = ($amount * $rate) / 100;
                        $total = $amount + $interest;

                        $set('interest_amount', $interest);
                        $set('total_amount', $total);
                    }),
                TextInput::make('interest_amount')
                    ->required()
                    ->numeric()
                    ->readOnly(),
                TextInput::make('total_amount')
                    ->required()
                    ->numeric()
                    ->readOnly(),
                DatePicker::make('transaction_date')
                    ->required()
                    ->default(now()),
                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
