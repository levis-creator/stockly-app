<?php

namespace App\Interfaces\Filament\Resources;

use App\Interfaces\Filament\Resources\DiscountRuleResource\Pages;
use App\Interfaces\Filament\Resources\DiscountRuleResource\RelationManagers;
use App\Domain\Discount\Models\DiscountRule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DiscountRuleResource extends Resource
{
    protected static ?string $model = DiscountRule::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Pricing';

    protected static ?int $navigationSort = 2;

    protected static ?int $navigationGroupSort = 50;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Discount Rules';
    }

    public static function getModelLabel(): string
    {
        return 'Discount Rule';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Discount Rules';
    }


    public static function getDescription(): string
    {
        return 'Create and manage discount rules for flexible pricing strategies. Set up percentage or fixed amount discounts with conditions like minimum quantity, usage limits, and validity periods. Discounts can be stacked for maximum customer savings.';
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
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\Select::make('type')
                    ->options([
                        'percentage' => 'Percentage',
                        'fixed' => 'Fixed Amount',
                        'bundle' => 'Bundle',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('value')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                Forms\Components\TextInput::make('min_quantity')
                    ->numeric()
                    ->minValue(0),
                Forms\Components\TextInput::make('min_amount')
                    ->numeric()
                    ->minValue(0),
                Forms\Components\TextInput::make('max_usage_per_customer')
                    ->numeric()
                    ->minValue(1),
                Forms\Components\TextInput::make('total_usage_limit')
                    ->numeric()
                    ->minValue(1),
                Forms\Components\DateTimePicker::make('valid_from')
                    ->required()
                    ->default(now()),
                Forms\Components\DateTimePicker::make('valid_to'),
                Forms\Components\Toggle::make('is_stackable')
                    ->default(true),
                Forms\Components\TextInput::make('priority')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'percentage', \App\Domain\Discount\Enums\DiscountType::PERCENTAGE => 'info',
                        'fixed', \App\Domain\Discount\Enums\DiscountType::FIXED => 'success',
                        'bundle', \App\Domain\Discount\Enums\DiscountType::BUNDLE => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('value')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('min_quantity')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('min_amount')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('current_usage')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_usage_limit')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_stackable')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('valid_from')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('valid_to')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'percentage' => 'Percentage',
                        'fixed' => 'Fixed Amount',
                        'bundle' => 'Bundle',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
                Tables\Filters\TernaryFilter::make('is_stackable')
                    ->label('Stackable'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            RelationManagers\DiscountApplicationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDiscountRules::route('/'),
            'create' => Pages\CreateDiscountRule::route('/create'),
            'view' => Pages\ViewDiscountRule::route('/{record}'),
            'edit' => Pages\EditDiscountRule::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
