<?php

namespace App\Interfaces\Filament\Widgets;

use App\Domain\ActivityLog\Models\ActivityLog;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentActivityWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    /**
     * Only show this widget to admins (users with view_all_data permission)
     */
    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->can('view_all_data');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ActivityLog::query()
                    ->with(['user'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->width('120px'),

                Tables\Columns\TextColumn::make('action')
                    ->label('Action')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        'restored' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->width('100px'),

                Tables\Columns\TextColumn::make('model_type')
                    ->label('Model')
                    ->formatStateUsing(function (?string $state): string {
                        if (!$state) return 'Unknown';
                        $parts = explode('\\', $state);
                        return end($parts);
                    })
                    ->badge()
                    ->color('info')
                    ->width('120px'),

                Tables\Columns\TextColumn::make('model_id')
                    ->label('Item ID')
                    ->searchable()
                    ->width('100px'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->placeholder('System')
                    ->width('150px'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated(false)
            ->striped()
            ->emptyStateHeading('No recent activity')
            ->emptyStateDescription('Activity will appear here as users interact with the system.')
            ->emptyStateIcon('heroicon-o-clock');
    }
}
