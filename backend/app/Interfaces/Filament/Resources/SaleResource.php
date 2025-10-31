<?php

namespace App\Interfaces\Filament\Resources;

use App\Interfaces\Filament\Resources\SaleResource\Pages;
use App\Interfaces\Filament\Resources\SaleResource\RelationManagers;
use App\Domain\Sales\Models\Sale;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 1;

    protected static ?int $navigationGroupSort = 40;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getNavigationLabel(): string
    {
        return 'Sales';
    }

    public static function getModelLabel(): string
    {
        return 'Sale';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Sales';
    }


    public static function getDescription(): string
    {
        return 'View and manage all sales transactions with comprehensive profit tracking. Each sale shows detailed profit margins, applied discounts, cost analysis, and pricing tier information for complete financial visibility.';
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
                    ->relationship(
                        name: 'branch',
                        titleAttribute: 'name',
                        modifyQueryUsing: function (Builder $query, callable $get) {
                            $companyId = $get('company_id') ?? auth()->user()->company_id;
                            return $query->where('company_id', $companyId);
                        }
                    )
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('user_id')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'name',
                        modifyQueryUsing: function (Builder $query, callable $get) {
                            $companyId = $get('company_id') ?? auth()->user()->company_id;
                            return $query->where('company_id', $companyId);
                        }
                    )
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('total_amount')
                    ->numeric()
                    ->step(0.01)
                    ->prefix('$')
                    ->required(),
                Forms\Components\TextInput::make('discount')
                    ->numeric()
                    ->step(0.01)
                    ->prefix('$')
                    ->default(0),
                Forms\Components\TextInput::make('tax_amount')
                    ->numeric()
                    ->step(0.01)
                    ->prefix('$')
                    ->default(0),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('completed')
                    ->required(),
                Forms\Components\Repeater::make('saleItems')
                    ->relationship('saleItems')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('quantity')
                            ->numeric()
                            ->step(0.01)
                            ->required(),
                        Forms\Components\TextInput::make('unit_price')
                            ->numeric()
                            ->step(0.01)
                            ->prefix('$')
                            ->required(),
                        Forms\Components\TextInput::make('total_price')
                            ->numeric()
                            ->step(0.01)
                            ->prefix('$')
                            ->required(),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company.name')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: !auth()->user()->can('view_all_data')),
                Tables\Columns\TextColumn::make('branch.name')
                    ->searchable()
                    ->sortable()
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('discount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state): string => match ($state->value ?? $state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->relationship('company', 'name'),
                Tables\Filters\SelectFilter::make('branch_id')
                    ->relationship('branch', 'name')
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name'),
                Tables\Filters\SelectFilter::make('status'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListSales::route('/'),
            'create' => Pages\CreateSale::route('/create'),
            'edit' => Pages\EditSale::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'company:id,name',
                'branch:id,name',
                'user:id,name',
                'saleItems.product:id,name,sku'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all sales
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
