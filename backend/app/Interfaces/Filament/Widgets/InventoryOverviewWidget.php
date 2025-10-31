<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Product\Models\Product;
use App\Domain\Stock\Models\BranchStock;
use App\Domain\Supply\Models\Supply;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class InventoryOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Inventory Overview';

    public function table(Table $table): Table
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $branchId = $user->branch_id;

        $query = BranchStock::query()
            ->with(['product', 'branch', 'company'])
            ->where('company_id', $companyId);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $table
            ->query($query->orderBy('qty_on_hand', 'asc')->limit(15))
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(25)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 25 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('product.sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable()
                    ->width('120px'),

                Tables\Columns\TextColumn::make('qty_on_hand')
                    ->label('Stock')
                    ->sortable()
                    ->badge()
                    ->color(function ($state): string {
                        if ($state <= 5) return 'danger';
                        if ($state <= 10) return 'warning';
                        return 'success';
                    })
                    ->width('100px'),

                Tables\Columns\TextColumn::make('qty_reserved')
                    ->label('Reserved')
                    ->sortable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->searchable()
                    ->sortable()
                    ->limit(20)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 20 ? $state : null;
                    })
                    ->visible(fn () => !$branchId), // Only show if not filtered by branch

                Tables\Columns\TextColumn::make('product.unit_price')
                    ->label('Unit Price')
                    ->money('KES')
                    ->sortable()
                    ->width('120px'),

                Tables\Columns\TextColumn::make('total_value')
                    ->label('Total Value')
                    ->getStateUsing(function ($record): string {
                        $totalValue = $record->qty_on_hand * $record->product->unit_price;
                        return 'KSh ' . number_format($totalValue, 2);
                    })
                    ->sortable()
                    ->width('120px'),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Edit Product')
                    ->icon('heroicon-m-pencil')
                    ->url(fn ($record): string => route('filament.admin.resources.products.edit', $record->product_id))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('qty_on_hand', 'asc');
    }
}
