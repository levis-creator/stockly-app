<?php

namespace App\Interfaces\Filament\Resources;

use App\Domain\ActivityLog\Models\ActivityLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'System';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationLabel(): string
    {
        return 'Activity Logs';
    }

    public static function getModelLabel(): string
    {
        return 'Activity Log';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Activity Logs';
    }


    public static function getDescription(): string
    {
        return 'Monitor system activity and user actions. Track all changes, logins, and important events for audit trails and security monitoring. Essential for compliance and system oversight.';
    }

    protected static ?int $navigationGroupSort = 60;

    /**
     * Determine if this resource should be registered in the navigation.
     * Users with view_all_data or view_activity_logs permission can see activity logs.
     */
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && (auth()->user()->can('view_all_data') || auth()->user()->can('view_activity_logs'));
    }

    /**
     * Determine if the user can view any records.
     * Users with view_all_data or view_activity_logs permission can access activity logs.
     */
    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->can('view_all_data') || auth()->user()->can('view_activity_logs'));
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('action')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('model_type')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('model_id')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('action')
                    ->searchable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('model_type')
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => class_basename($state)),
                Tables\Columns\TextColumn::make('model_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('action')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ]),
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                // No bulk actions for audit logs
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Interfaces\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs::route('/'),
            'view' => \App\Interfaces\Filament\Resources\ActivityLogResource\Pages\ViewActivityLog::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Activity logs are created automatically
    }

    public static function canEdit($record): bool
    {
        return false; // Activity logs are read-only
    }

    public static function canDelete($record): bool
    {
        return false; // Activity logs are read-only
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'user:id,name,company_id'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all activity logs
            if ($user->can('view_all_data')) {
                return $query;
            }
            
            // All other users are scoped to their company
            if ($user->company_id) {
                $query->whereHas('user', function ($q) use ($user) {
                    $q->where('company_id', $user->company_id);
                });
            }
        }
        
        return $query;
    }
}
