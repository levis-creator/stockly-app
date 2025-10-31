<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Branch\Models\Branch;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class BranchOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Branch Performance Overview';

    public function table(Table $table): Table
    {
        $user = Auth::user();
        $companyId = $user->company_id;

        $query = Branch::query()
            ->withCount(['users', 'sales', 'stockMovements'])
            ->withSum('sales', 'total_amount')
            ->where('company_id', $companyId);

        return $table
            ->query($query->orderBy('sales_sum_total_amount', 'desc')->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Branch Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(25)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 25 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state): string => match ($state?->value ?? $state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        'maintenance' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state): string => $state?->value ?? $state ?? 'Unknown')
                    ->sortable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('Staff')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->width('100px'),

                Tables\Columns\TextColumn::make('sales_count')
                    ->label('Sales')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->width('100px'),

                Tables\Columns\TextColumn::make('sales_sum_total_amount')
                    ->label('Revenue')
                    ->money('KES')
                    ->sortable()
                    ->weight('bold')
                    ->color('success')
                    ->width('120px'),

                Tables\Columns\TextColumn::make('stock_movements_count')
                    ->label('Stock Moves')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('warning')
                    ->width('120px'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Opened')
                    ->date('M j, Y')
                    ->sortable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('last_activity')
                    ->label('Last Activity')
                    ->getStateUsing(function (Branch $record): string {
                        $lastSale = $record->sales()->latest()->first();
                        return $lastSale ? $lastSale->created_at->diffForHumans() : 'No activity';
                    })
                    ->color('gray')
                    ->width('120px'),
            ])
            ->defaultSort('sales_sum_total_amount', 'desc')
            ->paginated([10, 25, 50])
            ->striped()
            ->emptyStateHeading('No branches found')
            ->emptyStateDescription('Branches will appear here once they are created.')
            ->emptyStateIcon('heroicon-o-building-office-2')
            ->actions([
                Tables\Actions\Action::make('edit_branch')
                    ->label('Edit Branch')
                    ->icon('heroicon-o-pencil')
                    ->color('primary')
                    ->url(fn (Branch $record): string => route('filament.admin.resources.branches.edit', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('view_sales')
                    ->label('View Sales')
                    ->icon('heroicon-o-chart-bar')
                    ->color('success')
                    ->url(fn (Branch $record): string => route('filament.admin.resources.sales.index', ['branch' => $record->id]))
                    ->openUrlInNewTab(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'maintenance' => 'Maintenance',
                    ]),

                Tables\Filters\Filter::make('high_performers')
                    ->label('High Performers')
                    ->query(fn (Builder $query): Builder => $query->where('sales_sum_total_amount', '>', 50000))
                    ->toggle(),

                Tables\Filters\Filter::make('recent_branches')
                    ->label('Recent (Last 30 days)')
                    ->query(fn (Builder $query): Builder => $query->where('created_at', '>=', now()->subDays(30)))
                    ->toggle(),
            ]);
    }
}
