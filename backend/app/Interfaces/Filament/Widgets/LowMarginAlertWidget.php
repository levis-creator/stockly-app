<?php

namespace App\Interfaces\Filament\Widgets;

use App\Application\Analytics\Services\ProfitAnalyticsService;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowMarginAlertWidget extends BaseWidget
{
    protected static ?string $heading = 'Low Margin Products Alert';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $profitService = app(ProfitAnalyticsService::class);
        
        // Get products with margin below 15%
        $lowMarginProducts = $profitService->getLowMarginProducts(15.0);
        
        return $table
            ->query($lowMarginProducts->toQuery())
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('Revenue')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_cost')
                    ->label('Cost')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_profit')
                    ->label('Profit')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('avg_margin_percentage')
                    ->label('Margin %')
                    ->formatStateUsing(fn ($state) => number_format($state, 1) . '%')
                    ->color(fn ($state) => $state < 10 ? 'danger' : ($state < 15 ? 'warning' : 'success'))
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('view_product')
                    ->label('View Product')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => route('filament.admin.resources.products.view', $record->product_id))
                    ->openUrlInNewTab(),
            ])
            ->emptyStateHeading('No Low Margin Products')
            ->emptyStateDescription('All products are performing well with healthy margins!')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
