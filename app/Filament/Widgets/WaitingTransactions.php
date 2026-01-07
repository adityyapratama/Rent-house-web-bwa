<?php

namespace App\Filament\Widgets;
use App\Models\Transaction;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Filters\SelectFilter;

class WaitingTransactions extends BaseWidget
{
    protected static ?int $short=3;
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaction::query()->where('status', 'Waiting')
            )
            ->columns([
                // ... ->columns([
                Tables\Columns\TextColumn::make('user.name')
                ->numeric()
                ->sortable()->weight(FontWeight::Bold),
            Tables\Columns\TextColumn::make('listing.title')
                ->numeric()
                ->sortable(),
            Tables\Columns\TextColumn::make('start_date')
                ->date()
                ->sortable(),
            Tables\Columns\TextColumn::make('end_date')
                ->date()
                ->sortable(),
            Tables\Columns\TextColumn::make('price_per_day')
                ->numeric()
                ->sortable(),
            Tables\Columns\TextColumn::make('total_days')
                ->numeric()
                ->sortable(),
            Tables\Columns\TextColumn::make('fee')
                ->numeric()
                ->sortable(),
            Tables\Columns\TextColumn::make('total_price')
                ->money('USD')
                ->sortable()
                ->weight(FontWeight::Bold),
            Tables\Columns\TextColumn::make('status')->badge()->color(fn( string $state)=> match($state){
                'waiting'=> 'warning',
                'approved'=> 'success',
                'canceled'=> 'danger',
                default=> 'secondary',
            }),


            Tables\Columns\TextColumn::make('deleted_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            Tables\Filters\TrashedFilter::make(),
            SelectFilter::make('status')
                ->options([
                    'waiting'=> 'Waiting',
                    'approved'=> 'Approved',
                    'canceled'=> 'Canceled',
                ]),
        ])
        ->actions([
            Action::make('approve')
            ->button()
            ->color('success')
            ->requiresConfirmation()
            -> action(function(Transaction $transaction){
                Transaction::find($transaction->id)->update([
                    'status'=>'approved',
                ]);
                Notification::make()
                ->title('Transaction approved')
                ->body('The transaction has been approved')
                ->icon('heroicon-o-check')
                ->send();
            })

            ->hidden(fn(Transaction $transaction)=>$transaction->status !== 'waiting')
            



            ]);
    }
}