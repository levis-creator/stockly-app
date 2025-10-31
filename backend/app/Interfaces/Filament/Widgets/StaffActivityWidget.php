<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\Sales\Models\Sale;
use App\Domain\User\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StaffActivityWidget extends BaseWidget
{
    protected static ?int $sort = 7;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Staff Performance (Today)';

    public function table(Table $table): Table
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $branchId = $user->branch_id;

        // Get users based on permissions
        $usersQuery = User::where('company_id', $companyId)
            ->where('is_active', true)
            ->where('id', '!=', $user->id); // Exclude self

        // If user has branch_id and only VIEW_BRANCH_DATA, filter by branch
        if ($branchId && !$user->can('view_company_data')) {
            $usersQuery->where('branch_id', $branchId);
        }

        return $table
            ->query($usersQuery->orderBy('last_login_at', 'desc'))
            ->columns([
                Tables\Columns\ImageColumn::make('avatar_url')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-avatar.png'))
                    ->width('40px'),

                Tables\Columns\TextColumn::make('name')
                    ->label('Staff Member')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(25)
                    ->width('200px'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->limit(25)
                    ->width('200px'),

                Tables\Columns\TextColumn::make('today_sales')
                    ->label('Sales Today')
                    ->getStateUsing(function (User $record) use ($branchId, $user): int {
                        $salesQuery = Sale::where('company_id', $record->company_id)
                            ->where('user_id', $record->id)
                            ->whereDate('created_at', today());
                        
                        if ($branchId && !$user->can('view_company_data')) {
                            $salesQuery->where('branch_id', $branchId);
                        }
                        
                        return $salesQuery->count();
                    })
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 20 => 'success',
                        $state >= 10 => 'info',
                        $state >= 1 => 'warning',
                        default => 'gray',
                    })
                    ->width('120px'),

                Tables\Columns\TextColumn::make('today_revenue')
                    ->label('Revenue Today')
                    ->getStateUsing(function (User $record) use ($branchId, $user): string {
                        $salesQuery = Sale::where('company_id', $record->company_id)
                            ->where('user_id', $record->id)
                            ->whereDate('created_at', today());
                        
                        if ($branchId && !$user->can('view_company_data')) {
                            $salesQuery->where('branch_id', $branchId);
                        }
                        
                        $revenue = $salesQuery->sum('total_amount') ?? 0;
                        return 'KSh ' . number_format($revenue, 2);
                    })
                    ->width('140px'),

                Tables\Columns\TextColumn::make('last_login_at')
                    ->label('Last Active')
                    ->dateTime('g:i A')
                    ->sortable()
                    ->color(function ($state): string {
                        if (!$state) return 'gray';
                        $hoursAgo = $state->diffInHours(now());
                        return $hoursAgo <= 1 ? 'success' : ($hoursAgo <= 8 ? 'warning' : 'gray');
                    })
                    ->placeholder('Never')
                    ->width('120px'),

                Tables\Columns\TextColumn::make('role_display')
                    ->label('Role')
                    ->getStateUsing(function (User $record): string {
                        $spatieRole = $record->roles->first();
                        if ($spatieRole) {
                            return $spatieRole->display_name ?? $spatieRole->name;
                        }
                        return $record->role?->value ?? 'No Role';
                    })
                    ->badge()
                    ->color('info')
                    ->width('150px'),
            ])
            ->actions([
                Tables\Actions\Action::make('view_profile')
                    ->label('View')
                    ->icon('heroicon-m-eye')
                    ->url(fn (User $record): string => route('filament.admin.resources.users.view', $record))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('last_login_at', 'desc')
            ->paginated(false)
            ->striped()
            ->emptyStateHeading('No active staff members')
            ->emptyStateDescription('Staff members will appear here once they are active.')
            ->emptyStateIcon('heroicon-o-users');
    }
}

