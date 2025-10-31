<?php

namespace App\Interfaces\Filament\Resources;

use App\Domain\Stock\Models\BranchStock;
use App\Interfaces\Filament\Resources\BranchStockResource\Pages;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BranchStockResource extends Resource
{
    protected static ?string $model = BranchStock::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 4;

    protected static ?int $navigationGroupSort = 30;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationLabel(): string
    {
        return 'Branch Stock';
    }

    public static function getModelLabel(): string
    {
        return 'Branch Stock';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Branch Stock';
    }


    public static function getDescription(): string
    {
        return 'Manage stock levels across all branches. View current inventory, adjust stock quantities, and monitor low stock alerts.';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->hidden(fn () => !auth()->user()->can('view_all_data'))
                    ->default(fn () => auth()->user()->company_id ?? null),

                Forms\Components\Select::make('branch_id')
                    ->relationship('branch', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $branch = \App\Domain\Branch\Models\Branch::find($state);
                            if ($branch) {
                                $set('company_id', $branch->company_id);
                            }
                        }
                    }),

                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} ({$record->sku})"),

                Forms\Components\TextInput::make('qty_on_hand')
                    ->label('Quantity on Hand')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->step(0.01),

                Forms\Components\TextInput::make('qty_reserved')
                    ->label('Quantity Reserved')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01)
                    ->default(0),

                Forms\Components\TextInput::make('average_cost')
                    ->label('Average Cost')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.01)
                    ->prefix('$'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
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
                    })
                    ->toggleable(isToggledHiddenByDefault: !auth()->user()->can('view_all_data')),

                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->searchable()
                    ->sortable()
                    ->limit(20)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 20 ? $state : null;
                    })
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),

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

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('branch_id')
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),

                Tables\Filters\SelectFilter::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('low_stock')
                    ->label('Low Stock Only')
                    ->query(fn (Builder $query): Builder => $query->where('qty_on_hand', '<=', 10)),

                Tables\Filters\Filter::make('out_of_stock')
                    ->label('Out of Stock')
                    ->query(fn (Builder $query): Builder => $query->where('qty_on_hand', '<=', 0)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('qty_on_hand', 'asc');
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
            'index' => Pages\ListBranchStocks::route('/'),
            'create' => Pages\CreateBranchStock::route('/create'),
            'view' => Pages\ViewBranchStock::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'product:id,name,sku,unit',
                'branch:id,name,company_id',
                'company:id,name'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all branch stocks
            if ($user->can('view_all_data')) {
                return $query;
            }
            
            // Users with VIEW_COMPANY_DATA permission can see all branches in their company
            if ($user->can('view_company_data')) {
                if ($user->company_id) {
                    $query->where('company_id', $user->company_id);
                }
                return $query;
            }
            
            // Users with only VIEW_BRANCH_DATA permission are scoped to their branch
            if ($user->branch_id) {
                $query->where('branch_id', $user->branch_id);
            } elseif ($user->company_id) {
                $query->where('company_id', $user->company_id);
            }
        }
        
        return $query;
    }
}
