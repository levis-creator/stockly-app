<?php

namespace App\Interfaces\Filament\Resources;

use App\Domain\Stock\Models\StockMovement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StockMovementResource extends Resource
{
    protected static ?string $model = StockMovement::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-up';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 5;

    protected static ?int $navigationGroupSort = 30;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationLabel(): string
    {
        return 'Stock Movements';
    }

    public static function getModelLabel(): string
    {
        return 'Stock Movement';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Stock Movements';
    }


    public static function getDescription(): string
    {
        return 'Monitor all stock movements and inventory changes. Track additions, deductions, transfers, and adjustments with detailed audit trails. Essential for inventory control and stock level monitoring.';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('type')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('quantity')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('previous_qty')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('new_qty')
                    ->required()
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('branch.name')
                    ->searchable()
                    ->sortable()
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('previous_qty')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('new_qty')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type'),
                Tables\Filters\SelectFilter::make('branch_id')
                    ->relationship('branch', 'name')
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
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
            'index' => \App\Interfaces\Filament\Resources\StockMovementResource\Pages\ListStockMovements::route('/'),
            'view' => \App\Interfaces\Filament\Resources\StockMovementResource\Pages\ViewStockMovement::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Stock movements are created automatically
    }

    public static function canEdit($record): bool
    {
        return false; // Stock movements are read-only
    }

    public static function canDelete($record): bool
    {
        return false; // Stock movements are read-only
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'product:id,name,sku,company_id',
                'branch:id,name,company_id',
                'user:id,name,company_id'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all stock movements
            if ($user->can('view_all_data')) {
                return $query;
            }
            
            // Users with VIEW_COMPANY_DATA permission can see all branches in their company
            if ($user->can('view_company_data')) {
                if ($user->company_id) {
                    $query->where(function ($q) use ($user) {
                        $q->whereHas('product', function ($productQuery) use ($user) {
                            $productQuery->where('company_id', $user->company_id);
                        })->orWhereHas('branch', function ($branchQuery) use ($user) {
                            $branchQuery->where('company_id', $user->company_id);
                        });
                    });
                }
                return $query;
            }
            
            // Users with only VIEW_BRANCH_DATA permission are scoped to their branch
            if ($user->branch_id) {
                $query->whereHas('branch', function ($branchQuery) use ($user) {
                    $branchQuery->where('id', $user->branch_id);
                });
            } elseif ($user->company_id) {
                $query->where(function ($q) use ($user) {
                    $q->whereHas('product', function ($productQuery) use ($user) {
                        $productQuery->where('company_id', $user->company_id);
                    })->orWhereHas('branch', function ($branchQuery) use ($user) {
                        $branchQuery->where('company_id', $user->company_id);
                    });
                });
            }
        }
        
        return $query;
    }
}
