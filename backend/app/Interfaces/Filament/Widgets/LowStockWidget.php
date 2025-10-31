<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Stock\Models\BranchStock;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LowStockWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Low Stock Alerts';

    public function table(Table $table): Table
    {
        $user = auth()->user();
        $query = BranchStock::query()
            ->with(['product', 'branch', 'company'])
            ->where('qty_on_hand', '<=', 10); // Low stock threshold

        // Apply company scoping for non-super-admin users
        if (!$user->hasRole('super_admin')) {
            $query->where('company_id', $user->company_id);
            
            // Apply branch scoping for regular users
            if ($user->branch_id && !$user->hasRole('admin')) {
                $query->where('branch_id', $user->branch_id);
            }
        }

        return $table
            ->query($query->orderBy('qty_on_hand', 'asc')->limit(20))
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 30 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('product.sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable()
                    ->width('120px'),

                Tables\Columns\TextColumn::make('company.name')
                    ->label('Company')
                    ->searchable()
                    ->sortable()
                    ->limit(20)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 20 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->searchable()
                    ->sortable()
                    ->limit(20)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 20 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('qty_on_hand')
                    ->label('Stock On Hand')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn (float $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 5 => 'warning',
                        $state <= 10 => 'info',
                        default => 'success',
                    })
                    ->width('120px'),

                Tables\Columns\TextColumn::make('qty_reserved')
                    ->label('Reserved')
                    ->numeric()
                    ->sortable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('available_qty')
                    ->label('Available')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn (float $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 5 => 'warning',
                        $state <= 10 => 'info',
                        default => 'success',
                    })
                    ->width('100px'),

                Tables\Columns\TextColumn::make('average_cost')
                    ->label('Avg Cost')
                    ->money('USD')
                    ->sortable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('product.unit')
                    ->label('Unit')
                    ->badge()
                    ->color('gray')
                    ->width('80px'),
            ])
            ->defaultSort('qty_on_hand', 'asc')
            ->paginated([10, 25, 50])
            ->striped()
            ->emptyStateHeading('No low stock items')
            ->emptyStateDescription('All products have sufficient stock levels.')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->actions([
                Tables\Actions\Action::make('view_stock')
                    ->label('View Stock')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn (BranchStock $record): string => route('filament.admin.resources.branch-stocks.view', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
