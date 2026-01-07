<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;




class MonthlyTransactionsChart extends ChartWidget
{
    protected static ?string $heading = 'Monthly Transactions';


    protected static ?int $short=2;
    protected function getData(): array
    {

        $data =Trend::model(Transaction::class)
        ->between(
            start: now()->startOfYear(),
            end: now()->endOfYear(),
        )
        ->perMonth()
        ->count();
        return [
            'datasets' => [
                [
                    'label' => 'Transactions Created',
                    'data' => $data->map(fn(TrendValue $value)=>$value->aggregate),
                   
                ],
            ],
            'labels' => $data->map(fn(TrendValue $value)=>$value->date),   
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    public function getDescription(): ?string
    {
        return 'The number of transactions created per month';
    }

    
}
