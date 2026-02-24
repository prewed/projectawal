<?php

namespace App\Filament\Resources\Transactions\Tables;

use App\Models\Transaction;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;



class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('transaction_code')
                    ->searchable()
                    ->description(fn (Transaction $record): string => $record->category?->name),

                TextColumn::make('user.name')
                    ->weight('bold')
                    ->label('Name')
                    ->icon(Heroicon::User)
                    ->searchable(),
                TextColumn::make('account.name')
                    ->label('Accounts Name')
                    ->badge()
                    ->icon(Heroicon::Banknotes),
                
                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'reviewing' => 'warning',
                        'income' => 'success',
                        'expense' => 'danger',
                    }),
                TextColumn::make('amount')
                    ->numeric()
                    ->prefix('Rp ')
                    ->sortable(),
                TextColumn::make('interest_rate')
                    ->numeric()
                    ->suffix(' %')
                    ->sortable(),
                TextColumn::make('interest_amount')
                    ->numeric()
                    ->prefix('Rp ')
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->numeric()
                    ->prefix('Rp ')
                    ->sortable(),
                TextColumn::make('transaction_date')
                    ->date('d F Y')
                    ->sortable(),
                TextColumn::make('description')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([

                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                    Action::make('invoice')
                        ->label('Invoice')
                        ->icon('heroicon-o-document')
                        ->action(function ($record) {

                            $pdf = Pdf::loadView('pdf.invoice', [
                                'transaction' => $record->load('user','category'),
                            ]);

                            return response()->streamDownload(
                                fn () => print($pdf->output()),
                                'invoice-'.$record->transaction_code.'.pdf'
                            );
                        }),
                ])
                
            ]);
            // ->toolbarActions([
            //     BulkActionGroup::make([
            //         DeleteBulkAction::make(),
            //     ]),
            // ]);
    }
}
