<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Listing;
use Carbon\Carbon;
use App\Models\Transaction;
use Illuminate\Support\Number;

class StatsOverview extends BaseWidget

{
    private function getPercentage(int $from ,int $to){
        return $to -$from / ($to + $from/2) * 100;
    }
    protected function getStats(): array
    {
        $newListing = Listing::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->count();
        $transactions = Transaction::whereStatus('approved')->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
        $prevTransactions = Transaction::whereStatus('approved')->whereMonth('created_at', Carbon::now()->subMonth()->month)->whereYear('created_at', Carbon::now()->subMonth()->year);
        $transactionPercentage = $this->getPercentage($prevTransactions->count(), $transactions->count());
        $revenuePercentage = $this->getPercentage($prevTransactions->sum('total_price'), $transactions->sum('total_price'));

        return [
            Stat::make('new listing of the mount', $newListing),
            Stat::make('Transaction of the mount', $transactions->count())
            ->description($transactionPercentage > 0 ? "{$transactionPercentage}% increased"  : "{$transactionPercentage}% decreased")
            ->descriptionIcon($transactionPercentage > 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down')
            ->color($transactionPercentage > 0 ? 'success' : 'danger'),
        
            Stat::make('Revenue of the mount', Number::currency($transactions->sum('total_price'), 'USD'))
            ->description($revenuePercentage > 0 ? "{$revenuePercentage}% increased"  : "{$revenuePercentage}% decreased")
            ->descriptionIcon($revenuePercentage > 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down')
            ->color($revenuePercentage > 0 ? 'success' : 'danger')
        ];
    }
}
