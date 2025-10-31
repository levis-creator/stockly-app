<?php

namespace App\Interfaces\Filament\Resources;

use App\Interfaces\Filament\Resources\ProductTaxCategoryResource\Pages;
use App\Interfaces\Filament\Resources\ProductTaxCategoryResource\RelationManagers;
use App\Domain\Product\Models\ProductTaxCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductTaxCategoryResource extends Resource
{
    protected static ?string $model = ProductTaxCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 7;

    protected static ?int $navigationGroupSort = 30;

    protected static ?string $recordTitleAttribute = 'code';

    public static function getGloballySearchableAttributes(): array
    {
        return ['code', 'description'];
    }

    public static function getNavigationLabel(): string
    {
        return 'Tax Categories';
    }

    public static function getModelLabel(): string
    {
        return 'Tax Category';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Tax Categories';
    }


    public static function getDescription(): string
    {
        return 'Manage product tax categories for accurate tax calculations. Create tax categories with different rates and apply them to products for proper tax handling during sales.';
    }

    protected static ?string $navigationLabel = 'Tax Categories';

    protected static ?string $modelLabel = 'Tax Category';

    protected static ?string $pluralModelLabel = 'Tax Categories';

    public static function canAccess(): bool
    {
        \Log::info('ProductTaxCategoryResource - canAccess called');
        // Temporarily allow access for testing
        return true;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // Apply company scoping for users without VIEW_ALL_DATA permission
        if (auth()->check()) {
            $user = auth()->user();
            if (!$user->can('view_all_data') && $user->company_id) {
                $query->where('company_id', $user->company_id);
            }
        }
        
        return $query;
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
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->label('Tax Code')
                    ->helperText('Unique identifier for this tax category'),
                Forms\Components\TextInput::make('rate_percent')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->step(0.01)
                    ->suffix('%')
                    ->label('Tax Rate (%)')
                    ->helperText('Tax rate as a percentage (e.g., 8.5 for 8.5%)'),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->maxLength(500)
                    ->rows(3)
                    ->helperText('Description of what this tax category applies to'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Tax Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('rate_percent')
                    ->label('Tax Rate')
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('company.name')
                    ->label('Company')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: !auth()->user()->can('view_all_data')),
                Tables\Columns\TextColumn::make('products_count')
                    ->label('Products Using')
                    ->counts('products')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete Tax Category')
                    ->modalDescription('Are you sure you want to delete this tax category? This action cannot be undone.')
                    ->modalSubmitActionLabel('Yes, delete it'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Delete Selected Tax Categories')
                        ->modalDescription('Are you sure you want to delete the selected tax categories? This action cannot be undone.')
                        ->modalSubmitActionLabel('Yes, delete them'),
                ]),
            ])
            ->defaultSort('code');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ProductsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductTaxCategories::route('/'),
            'create' => Pages\CreateProductTaxCategory::route('/create'),
            'edit' => Pages\EditProductTaxCategory::route('/{record}/edit'),
        ];
    }
}
