<?php

namespace App\Interfaces\Filament\Resources\ProductResource\RelationManagers;

use App\Domain\Product\Models\ProductBranchPrice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductBranchPricesRelationManager extends RelationManager
{
    protected static string $relationship = 'branchPrices';

    protected static ?string $title = 'Standard Pricing';

    protected static ?string $modelLabel = 'Branch Price';

    protected static ?string $pluralModelLabel = 'Branch Prices';

    public function form(Form $form): Form
    {
        return $form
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
                    ->placeholder('Select branch')
                    ->helperText('Choose the branch for this pricing'),
                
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
                    ->required()
                    ->helperText('Type of pricing'),
                
                Forms\Components\DateTimePicker::make('effective_from')
                    ->required()
                    ->default(now())
                    ->helperText('When this pricing becomes effective'),
                
                Forms\Components\DateTimePicker::make('effective_to')
                    ->helperText('When this pricing expires (leave empty for indefinite)'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->searchable()
                    ->sortable()
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                
                Tables\Columns\TextColumn::make('selling_price')
                    ->label('Selling Price')
                    ->money('USD')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('cost_price')
                    ->label('Cost Price')
                    ->money('USD')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('price_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn ($state): string => match ($state?->value ?? $state) {
                        'standard' => 'success',
                        'promotional' => 'warning',
                        'seasonal' => 'info',
                        'clearance' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state): string => match ($state?->value ?? $state) {
                        'standard' => 'Standard',
                        'promotional' => 'Promotional',
                        'seasonal' => 'Seasonal',
                        'clearance' => 'Clearance',
                        default => 'Unknown',
                    })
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
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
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
                
                Tables\Filters\SelectFilter::make('price_type')
                    ->options([
                        'standard' => 'Standard',
                        'promotional' => 'Promotional',
                        'seasonal' => 'Seasonal',
                        'clearance' => 'Clearance',
                    ]),
                
                Tables\Filters\Filter::make('effective_now')
                    ->label('Currently Effective')
                    ->query(fn (Builder $query): Builder => $query->where('effective_from', '<=', now())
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
            ->emptyStateHeading('No Branch Prices')
            ->emptyStateDescription('Add branch-specific pricing for this product.')
            ->emptyStateIcon('heroicon-o-currency-dollar');
    }
}
