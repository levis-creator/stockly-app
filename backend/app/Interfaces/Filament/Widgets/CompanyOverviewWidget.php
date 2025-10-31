<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Company\Models\Company;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CompanyOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Company Performance Overview';

    public function table(Table $table): Table
    {
        $user = auth()->user();
        $query = Company::query()
            ->withCount(['users', 'products', 'sales', 'branches'])
            ->withSum('sales', 'total_amount');

        // Apply scoping for non-super-admin users
        if (!$user->hasRole('super_admin')) {
            $query->where('id', $user->company_id);
        }

        return $table
            ->query($query->orderBy('sales_sum_total_amount', 'desc')->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Company Name')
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
                        'suspended' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state): string => $state?->value ?? $state ?? 'Unknown')
                    ->sortable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('branches_count')
                    ->label('Branches')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->width('100px'),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('Users')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->width('100px'),

                Tables\Columns\TextColumn::make('products_count')
                    ->label('Products')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('warning')
                    ->width('100px'),

                Tables\Columns\TextColumn::make('sales_count')
                    ->label('Sales')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->width('100px'),

                Tables\Columns\TextColumn::make('sales_sum_total_amount')
                    ->label('Total Revenue')
                    ->money('USD')
                    ->sortable()
                    ->weight('bold')
                    ->color('success')
                    ->width('120px'),

                Tables\Columns\TextColumn::make('currency')
                    ->label('Currency')
                    ->badge()
                    ->color('gray')
                    ->width('80px'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Joined')
                    ->date('M j, Y')
                    ->sortable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('last_activity')
                    ->label('Last Activity')
                    ->getStateUsing(function (Company $record): string {
                        $lastSale = $record->sales()->latest()->first();
                        return $lastSale ? $lastSale->created_at->diffForHumans() : 'No activity';
                    })
                    ->color('gray')
                    ->width('120px'),
            ])
            ->defaultSort('sales_sum_total_amount', 'desc')
            ->paginated([10, 25, 50])
            ->striped()
            ->emptyStateHeading('No companies found')
            ->emptyStateDescription('Companies will appear here once they are created.')
            ->emptyStateIcon('heroicon-o-building-office')
            ->actions([
                Tables\Actions\Action::make('edit_company')
                    ->label('Edit Company')
                    ->icon('heroicon-o-pencil')
                    ->color('primary')
                    ->url(fn (Company $record): string => route('filament.admin.resources.companies.edit', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('view_sales')
                    ->label('View Sales')
                    ->icon('heroicon-o-chart-bar')
                    ->color('success')
                    ->url(fn (Company $record): string => route('filament.admin.resources.sales.index'))
                    ->openUrlInNewTab(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'suspended' => 'Suspended',
                    ]),

                Tables\Filters\Filter::make('high_performers')
                    ->label('High Performers')
                    ->query(fn (Builder $query): Builder => $query->where('sales_sum_total_amount', '>', 10000))
                    ->toggle(),

                Tables\Filters\Filter::make('recent_companies')
                    ->label('Recent (Last 30 days)')
                    ->query(fn (Builder $query): Builder => $query->where('created_at', '>=', now()->subDays(30)))
                    ->toggle(),
            ]);
    }
}
