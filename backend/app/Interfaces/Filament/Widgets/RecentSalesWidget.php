<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Sales\Models\Sale;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class RecentSalesWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Recent Sales';

    public function table(Table $table): Table
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $branchId = $user->branch_id;

        $query = Sale::query()
            ->with(['user', 'branch'])
            ->where('company_id', $companyId)
            ->orderBy('created_at', 'desc')
            ->limit(10);

        // If user has branch_id and only VIEW_BRANCH_DATA, filter by branch
        if ($branchId && !$user->can('view_company_data')) {
            $query->where('branch_id', $branchId);
        }

        return $table
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Sale #')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($state): string => '#' . str_pad($state, 6, '0', STR_PAD_LEFT))
                    ->width('100px'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Cashier')
                    ->searchable()
                    ->sortable()
                    ->limit(20)
                    ->width('150px'),

                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->searchable()
                    ->sortable()
                    ->limit(20)
                    ->visible(fn () => $user->can('view_all_data') || $user->can('view_company_data'))
                    ->width('120px'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Amount')
                    ->money('KES')
                    ->sortable()
                    ->weight('bold')
                    ->width('120px'),

                Tables\Columns\TextColumn::make('discount')
                    ->label('Discount')
                    ->money('KES')
                    ->sortable()
                    ->color('warning')
                    ->width('100px'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state): string => match ($state->value ?? $state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        'refunded' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state): string => ucfirst($state->value ?? $state))
                    ->width('100px'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->width('150px'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('View')
                    ->icon('heroicon-m-eye')
                    ->url(fn (Sale $record): string => route('filament.admin.resources.sales.edit', $record))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated(false)
            ->striped()
            ->emptyStateHeading('No recent sales')
            ->emptyStateDescription('Sales will appear here as transactions are completed.')
            ->emptyStateIcon('heroicon-o-shopping-cart');
    }
}

