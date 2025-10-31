<?php

namespace App\Interfaces\Filament\Resources;

use App\Interfaces\Filament\Resources\ProductResource\Pages;
use App\Interfaces\Filament\Resources\ProductResource\RelationManagers;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Models\ProductAttribute;
use App\Domain\Product\Models\ProductAttributeValue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 1;

    protected static ?int $navigationGroupSort = 30;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Products';
    }

    public static function getModelLabel(): string
    {
        return 'Product';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Products';
    }


    public static function getDescription(): string
    {
        return 'Manage your product catalog with comprehensive details including SKU, pricing, tax categories, and inventory tracking. Products support multi-tier pricing, cost tracking, and profit analysis for optimal business management.';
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
                Forms\Components\TextInput::make('sku')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('barcode')
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('barcode_type')
                    ->options([
                        'Code128' => 'Code128',
                        'EAN13' => 'EAN13',
                        'QR' => 'QR',
                    ]),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('unit')
                    ->required()
                    ->maxLength(50),
                Forms\Components\Select::make('tax_category_id')
                    ->relationship('taxCategory', 'code')
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->code . ' (' . $record->rate_percent . '%)'),
                Forms\Components\Select::make('product_category_id')
                    ->label('Category')
                    ->relationship(
                        name: 'productCategory',
                        titleAttribute: 'name',
                        modifyQueryUsing: function (Builder $query, callable $get) {
                            $companyId = $get('company_id') ?? auth()->user()->company_id;
                            $branchId = $get('branch_id') ?? auth()->user()->branch_id;
                            $query->where('company_id', $companyId);
                            if ($branchId) {
                                $query->where(function(Builder $q) use ($branchId) {
                                    $q->whereNull('branch_id')->orWhere('branch_id', $branchId);
                                });
                            }
                            return $query;
                        }
                    )
                    ->searchable()
                    ->preload()
                    ->placeholder('Select category')
                    ->helperText('Choose a category for this product (scoped by branch)')
                    ->nullable(),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
                
                Forms\Components\Section::make('Product Variants')
                    ->description('Add product variants with different attributes (e.g., Color, Size). Each variant will have its own SKU, pricing, and inventory.')
                    ->schema([
                        Forms\Components\Repeater::make('variants')
                            ->relationship('variants')
                            ->schema([
                                Forms\Components\Group::make([
                                    Forms\Components\Select::make('attribute_values')
                                        ->label('Attribute Values')
                                        ->options(function () {
                                            $companyId = auth()->user()->company_id;
                                            $attributes = ProductAttribute::where('company_id', $companyId)
                                                ->where('is_active', true)
                                                ->with(['attributeValues' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
                                                ->orderBy('sort_order')
                                                ->get();
                                            
                                            $options = [];
                                            foreach ($attributes as $attribute) {
                                                foreach ($attribute->attributeValues as $value) {
                                                    $options[$value->id] = $attribute->display_name . ': ' . $value->value;
                                                }
                                            }
                                            return $options;
                                        })
                                        ->multiple()
                                        ->required()
                                        ->searchable()
                                        ->preload()
                                        ->dehydrated(true)
                                        ->helperText('Select attribute values for this variant (e.g., Red, Large)')
                                        ->columnSpanFull(),
                                    
                                    Forms\Components\TextInput::make('sku')
                                        ->required()
                                        ->maxLength(100)
                                        ->unique(ignoreRecord: true)
                                        ->helperText('Unique SKU for this variant'),
                                    
                                    Forms\Components\TextInput::make('barcode')
                                        ->maxLength(100)
                                        ->unique(ignoreRecord: true)
                                        ->helperText('Optional barcode for this variant'),
                                    
                                    Forms\Components\TextInput::make('name')
                                        ->maxLength(255)
                                        ->helperText('Auto-generated from attributes if left empty'),
                                    
                                    Forms\Components\Textarea::make('description')
                                        ->columnSpanFull()
                                        ->helperText('Optional description override for this variant'),
                                    
                                    Forms\Components\Select::make('tax_category_id')
                                        ->relationship('taxCategory', 'code')
                                        ->searchable()
                                        ->preload()
                                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->code . ' (' . $record->rate_percent . '%)')
                                        ->helperText('Inherits from parent product if not specified'),
                                    
                                    Forms\Components\Toggle::make('is_active')
                                        ->default(true)
                                        ->helperText('Whether this variant is active'),
                                ])
                                ->columns(2),
                                
                                Forms\Components\Section::make('Variant Pricing')
                                    ->description('Set branch-specific pricing for this variant')
                                    ->schema([
                                        Forms\Components\Repeater::make('branchPrices')
                                            ->relationship('branchPrices')
                                            ->schema([
                                                Forms\Components\Select::make('branch_id')
                                                    ->relationship(
                                                        name: 'branch',
                                                        titleAttribute: 'name',
                                                        modifyQueryUsing: function (Builder $query) {
                                                            $companyId = auth()->user()->company_id;
                                                            return $query->where('company_id', $companyId);
                                                        }
                                                    )
                                                    ->searchable()
                                                    ->preload()
                                                    ->required()
                                                    ->placeholder('Select branch'),
                                                
                                                Forms\Components\TextInput::make('selling_price')
                                                    ->required()
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->helperText('Selling price for this variant at this branch'),
                                                
                                                Forms\Components\TextInput::make('cost_price')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->helperText('Cost price for profit calculation'),
                                                
                                                Forms\Components\Select::make('price_type')
                                                    ->options([
                                                        'standard' => 'Standard',
                                                        'promotional' => 'Promotional',
                                                        'seasonal' => 'Seasonal',
                                                        'clearance' => 'Clearance',
                                                    ])
                                                    ->default('standard')
                                                    ->required(),
                                                
                                                Forms\Components\DateTimePicker::make('effective_from')
                                                    ->required()
                                                    ->default(now())
                                                    ->helperText('When this pricing becomes effective'),
                                                
                                                Forms\Components\DateTimePicker::make('effective_to')
                                                    ->helperText('When this pricing expires (leave empty for indefinite)'),
                                            ])
                                            ->columns(2)
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => 
                                                $state['branch']['name'] ?? 'New Branch Price'
                                            )
                                            ->addActionLabel('Add Branch Price'),
                                    ])
                                    ->collapsible()
                                    ->collapsed(),
                            ])
                            ->columns(1)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                $name = $state['name'] ?? 'New Variant';
                                $sku = $state['sku'] ?? '';
                                return $sku ? "{$name} ({$sku})" : $name;
                            })
                            ->addActionLabel('Add Variant')
                            ->defaultItems(0)
                            ->hiddenLabel(),
                    ])
                    ->collapsible()
                    ->collapsed(),
                
                Forms\Components\Section::make('Standard Pricing')
                    ->description('Set base selling and cost prices for each branch')
                    ->schema([
                        Forms\Components\Repeater::make('branchPrices')
                            ->relationship('branchPrices')
                            ->schema([
                                Forms\Components\Select::make('branch_id')
                                    ->relationship(
                                        name: 'branch',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: function (Builder $query) {
                                            $companyId = auth()->user()->company_id;
                                            return $query->where('company_id', $companyId);
                                        }
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Select branch'),
                                
                                Forms\Components\TextInput::make('selling_price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$')
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->helperText('Base selling price for this branch'),
                                
                                Forms\Components\TextInput::make('cost_price')
                                    ->numeric()
                                    ->prefix('$')
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->helperText('Cost price for profit calculation'),
                                
                                Forms\Components\Select::make('price_type')
                                    ->options([
                                        'standard' => 'Standard',
                                        'promotional' => 'Promotional',
                                        'seasonal' => 'Seasonal',
                                        'clearance' => 'Clearance',
                                    ])
                                    ->default('standard')
                                    ->required(),
                                
                                Forms\Components\DateTimePicker::make('effective_from')
                                    ->required()
                                    ->default(now())
                                    ->helperText('When this pricing becomes effective'),
                                
                                Forms\Components\DateTimePicker::make('effective_to')
                                    ->helperText('When this pricing expires (leave empty for indefinite)'),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => 
                                $state['branch']['name'] ?? 'New Branch Price'
                            )
                            ->addActionLabel('Add Branch Price'),
                    ])
                    ->collapsible()
                    ->collapsed(),
                
                Forms\Components\Section::make('Price Tiers (Optional)')
                    ->description('Configure special pricing tiers like Retail, Wholesale, VIP with quantity thresholds')
                    ->schema([
                        Forms\Components\Repeater::make('productPriceTiers')
                            ->relationship('productPriceTiers')
                            ->schema([
                                Forms\Components\Select::make('price_tier_id')
                                    ->relationship(
                                        name: 'priceTier',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: function (Builder $query) {
                                            $companyId = auth()->user()->company_id;
                                            return $query->where('company_id', $companyId)
                                                        ->where('is_active', true);
                                        }
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name . ' - ' . $record->description)
                                    ->helperText('Select a pricing tier (e.g., Retail, Wholesale, VIP)'),
                                
                                Forms\Components\Select::make('branch_id')
                                    ->relationship(
                                        name: 'branch',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: function (Builder $query) {
                                            $companyId = auth()->user()->company_id;
                                            return $query->where('company_id', $companyId);
                                        }
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('All Branches (leave empty for global pricing)')
                                    ->helperText('Leave empty to apply to all branches'),
                                
                                Forms\Components\TextInput::make('selling_price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$')
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->helperText('Special price for this tier'),
                                
                                Forms\Components\TextInput::make('min_quantity')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0.01)
                                    ->default(1)
                                    ->step(0.01)
                                    ->helperText('Minimum quantity required for this tier'),
                                
                                Forms\Components\DateTimePicker::make('effective_from')
                                    ->required()
                                    ->default(now())
                                    ->helperText('When this tier pricing becomes effective'),
                                
                                Forms\Components\DateTimePicker::make('effective_to')
                                    ->helperText('When this tier pricing expires (leave empty for indefinite)'),
                                
                                Forms\Components\Toggle::make('is_active')
                                    ->default(true)
                                    ->helperText('Whether this tier pricing is currently active'),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => 
                                $state['priceTier']['name'] ?? 'New Price Tier'
                            )
                            ->addActionLabel('Add Price Tier'),
                    ])
                    ->collapsible()
                    ->collapsed(),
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
                Tables\Columns\TextColumn::make('sku')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('barcode')
                    ->searchable(),
                Tables\Columns\TextColumn::make('unit')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('branchPrices_count')
                    ->label('Branch Prices')
                    ->counts('branchPrices')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('productPriceTiers_count')
                    ->label('Price Tiers')
                    ->counts('productPriceTiers')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            RelationManagers\ProductBranchPricesRelationManager::class,
            RelationManagers\ProductPriceTiersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'company:id,name',
                'branch:id,name',
                'taxCategory:id,code,rate_percent'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all products
            if ($user->can('view_all_data')) {
                return $query;
            }
            
            // Users with VIEW_COMPANY_DATA permission can see all products in their company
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
