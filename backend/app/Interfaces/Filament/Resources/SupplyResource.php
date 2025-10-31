<?php

namespace App\Interfaces\Filament\Resources;

use App\Interfaces\Filament\Resources\SupplyResource\Pages;
use App\Interfaces\Filament\Resources\SupplyResource\RelationManagers;
use App\Domain\Supply\Models\Supply;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SupplyResource extends Resource
{
    protected static ?string $model = Supply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 6;

    protected static ?int $navigationGroupSort = 30;

    protected static ?string $recordTitleAttribute = 'supplier_name';

    public static function getNavigationLabel(): string
    {
        return 'Supplies';
    }

    public static function getModelLabel(): string
    {
        return 'Supply';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Supplies';
    }


    public static function getDescription(): string
    {
        return 'Track incoming supplies and inventory receipts. Manage supply deliveries, update stock levels, and maintain accurate inventory records. Essential for inventory management and stock level monitoring.';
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
                Forms\Components\Select::make('supply_category_id')
                    ->relationship(
                        name: 'supplyCategory',
                        titleAttribute: 'name',
                        modifyQueryUsing: function (Builder $query, callable $get) {
                            $companyId = $get('company_id') ?? auth()->user()->company_id;
                            return $query->where('company_id', $companyId);
                        }
                    )
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('unit')
                    ->required()
                    ->maxLength(50),
                Forms\Components\TextInput::make('cost_price')
                    ->numeric()
                    ->step(0.01)
                    ->prefix('$'),
                Forms\Components\TextInput::make('quantity_on_hand')
                    ->numeric()
                    ->step(0.01)
                    ->default(0),
                Forms\Components\TextInput::make('reorder_level')
                    ->numeric()
                    ->step(0.01)
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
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
                Tables\Columns\TextColumn::make('supplyCategory.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit')
                    ->searchable(),
                Tables\Columns\TextColumn::make('cost_price')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('quantity_on_hand')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reorder_level')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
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
                Tables\Filters\SelectFilter::make('supply_category_id')
                    ->relationship('supplyCategory', 'name'),
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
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
            'index' => Pages\ListSupplies::route('/'),
            'create' => Pages\CreateSupply::route('/create'),
            'edit' => Pages\EditSupply::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'company:id,name',
                'branch:id,name',
                'supplyCategory:id,name'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all supplies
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
