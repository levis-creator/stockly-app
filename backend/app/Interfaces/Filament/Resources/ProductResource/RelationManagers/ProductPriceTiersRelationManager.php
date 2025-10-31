<?php

namespace App\Interfaces\Filament\Resources\ProductResource\RelationManagers;

use App\Domain\Product\Models\ProductPriceTier;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductPriceTiersRelationManager extends RelationManager
{
    protected static string $relationship = 'productPriceTiers';

    protected static ?string $title = 'Price Tiers';

    protected static ?string $modelLabel = 'Price Tier';

    protected static ?string $pluralModelLabel = 'Price Tiers';

    public function form(Form $form): Form
    {
        return $form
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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('priceTier.name')
                    ->label('Tier Name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('priceTier.description')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),
                
                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->searchable()
                    ->sortable()
                    ->placeholder('All Branches')
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                
                Tables\Columns\TextColumn::make('selling_price')
                    ->label('Price')
                    ->money('USD')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('min_quantity')
                    ->label('Min Qty')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('effective_from')
                    ->label('Effective From')
                    ->dateTime()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('effective_to')
                    ->label('Effective To')
                    ->dateTime()
                    ->placeholder('Indefinite')
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('price_tier_id')
                    ->relationship('priceTier', 'name')
                    ->searchable()
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('branch_id')
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
                
                Tables\Filters\Filter::make('effective_now')
                    ->label('Currently Effective')
                    ->query(fn (Builder $query): Builder => $query->where('is_active', true)
                        ->where('effective_from', '<=', now())
                        ->where(function ($q) {
                            $q->whereNull('effective_to')
                              ->orWhere('effective_to', '>=', now());
                        })),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        // Set the product_id from the parent record
                        $data['product_id'] = $this->ownerRecord->id;
                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('effective_from', 'desc')
            ->emptyStateHeading('No Price Tiers')
            ->emptyStateDescription('Add special pricing tiers for this product (e.g., Retail, Wholesale, VIP).')
            ->emptyStateIcon('heroicon-o-tag');
    }
}

