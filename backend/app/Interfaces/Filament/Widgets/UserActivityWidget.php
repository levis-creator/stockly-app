<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\User\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class UserActivityWidget extends BaseWidget
{
    protected static ?int $sort = 6;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Recent User Activity';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::query()
                    ->with(['company', 'branch'])
                    ->whereNotNull('last_login_at')
                    ->orderBy('last_login_at', 'desc')
                    ->limit(20)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('avatar_url')
                    ->label('Avatar')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-avatar.png'))
                    ->width('40px'),

                Tables\Columns\TextColumn::make('name')
                    ->label('User Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(20)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 20 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->limit(25)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 25 ? $state : null;
                    }),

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
                    ->limit(15)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 15 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('last_login_at')
                    ->label('Last Login')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->color('success')
                    ->width('140px'),

                Tables\Columns\TextColumn::make('login_status')
                    ->label('Status')
                    ->getStateUsing(function (User $record): string {
                        if (!$record->last_login_at) {
                            return 'Never';
                        }
                        
                        $hoursSinceLogin = $record->last_login_at->diffInHours(now());
                        
                        return match (true) {
                            $hoursSinceLogin <= 1 => 'Online',
                            $hoursSinceLogin <= 24 => 'Active Today',
                            $hoursSinceLogin <= 168 => 'Active This Week',
                            default => 'Inactive',
                        };
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Online' => 'success',
                        'Active Today' => 'info',
                        'Active This Week' => 'warning',
                        'Inactive' => 'danger',
                        'Never' => 'gray',
                        default => 'gray',
                    })
                    ->width('120px'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->width('80px'),
            ])
            ->defaultSort('last_login_at', 'desc')
            ->paginated(false)
            ->striped()
            ->emptyStateHeading('No user activity')
            ->emptyStateDescription('User login activity will appear here.')
            ->emptyStateIcon('heroicon-o-users')
            ->actions([
                Tables\Actions\Action::make('view_user')
                    ->label('View Profile')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->url(fn (User $record): string => route('filament.admin.resources.users.view', $record))
                    ->openUrlInNewTab(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Users Only')
                    ->placeholder('All users')
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only'),

                Tables\Filters\Filter::make('recent_activity')
                    ->label('Active Today')
                    ->query(fn (Builder $query): Builder => $query->where('last_login_at', '>=', now()->startOfDay()))
                    ->toggle(),

                Tables\Filters\Filter::make('online_users')
                    ->label('Online (Last Hour)')
                    ->query(fn (Builder $query): Builder => $query->where('last_login_at', '>=', now()->subHour()))
                    ->toggle(),
            ]);
    }
}
