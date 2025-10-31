<?php

namespace App\Interfaces\Filament\Resources;

use App\Interfaces\Filament\Resources\CompanyResource\Pages;
use App\Interfaces\Filament\Resources\CompanyResource\RelationManagers;
use App\Domain\Company\Models\Company;
use App\Application\Company\Services\FeatureService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'Organization';

    protected static ?int $navigationSort = 1;

    protected static ?int $navigationGroupSort = 10;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Companies';
    }

    public static function getModelLabel(): string
    {
        return 'Company';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Companies';
    }


    public static function getDescription(): string
    {
        return 'Manage company profiles and organizational settings. Configure company details, enable/disable features, and manage multi-tenant settings. Essential for system administration and company management.';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Company Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kra_pin')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->columnSpanFull(),
                        Forms\Components\Select::make('currency')
                            ->options([
                                'KES' => 'Kenyan Shilling (KES)',
                                'USD' => 'US Dollar (USD)',
                                'EUR' => 'Euro (EUR)',
                                'GBP' => 'British Pound (GBP)',
                                'NGN' => 'Nigerian Naira (NGN)',
                                'ZAR' => 'South African Rand (ZAR)',
                                'UGX' => 'Ugandan Shilling (UGX)',
                                'TZS' => 'Tanzanian Shilling (TZS)',
                                'ETB' => 'Ethiopian Birr (ETB)',
                                'GHS' => 'Ghanaian Cedi (GHS)',
                                'RWF' => 'Rwandan Franc (RWF)',
                                'BIF' => 'Burundian Franc (BIF)',
                            ])
                            ->searchable()
                            ->preload()
                            ->required()
                            ->default('KES'),
                        Forms\Components\TextInput::make('time_zone')
                            ->default('Africa/Nairobi')
                            ->maxLength(255),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'suspended' => 'Suspended',
                            ])
                            ->default('active'),
                        Forms\Components\FileUpload::make('logo_url')
                            ->image()
                            ->directory('company-logos')
                            ->visibility('public'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Feature Toggles')
                    ->description('Enable or disable features for this company')
                    ->schema([
                        Forms\Components\Toggle::make('features.pos')
                            ->label('POS (Point of Sale)')
                            ->helperText('Enable point of sale functionality'),

                        Forms\Components\Toggle::make('features.supplies')
                            ->label('Supplies Management')
                            ->helperText('Enable supplies and inventory management'),

                        Forms\Components\Toggle::make('features.reports')
                            ->label('Reports & Analytics')
                            ->helperText('Enable reporting and analytics features'),

                        Forms\Components\Toggle::make('features.barcode_scanning')
                            ->label('Barcode / QR Scanning')
                            ->helperText('Enable barcode and QR code scanning functionality'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo_url')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kra_pin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('currency')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state): string => match ($state->value ?? $state) {
                        'active' => 'success',
                        'inactive' => 'warning',
                        'suspended' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('branches_count')
                    ->counts('branches')
                    ->label('Branches'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status'),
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
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'branches:id,name,company_id'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all companies
            if ($user->can('view_all_data')) {
                return $query;
            }
            
            // All other users can only see their own company
            if ($user->company_id) {
                $query->where('id', $user->company_id);
            }
        }
        
        return $query;
    }
}
