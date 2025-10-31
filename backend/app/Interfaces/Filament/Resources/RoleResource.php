<?php

namespace App\Interfaces\Filament\Resources;

use App\Application\User\Services\PermissionService;
use App\Domain\User\Models\Permission;
use App\Domain\User\Models\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?int $navigationSort = 2;

    protected static ?int $navigationGroupSort = 20;
    
    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Roles';
    }

    public static function getModelLabel(): string
    {
        return 'Role';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Roles';
    }


    public static function getDescription(): string
    {
        return 'Define and manage user roles with specific permissions. Create custom roles for different user types (Manager, Cashier, etc.) and assign granular permissions for secure access control across the system.';
    }
    
    // Re-enable the resource for super admin access
    public static function canAccess(): bool
    {
        return true;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Role Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true, modifyRuleUsing: function (callable $get, $rule) {
                                $companyId = $get('company_id');
                                if ($companyId) {
                                    return $rule->where('company_id', $companyId);
                                } else {
                                    return $rule->whereNull('company_id');
                                }
                            })
                            ->regex('/^[a-z_]+$/')
                            ->helperText('Use lowercase letters and underscores only (e.g., custom_role)'),
                        Forms\Components\TextInput::make('display_name')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Human-readable name for the role'),
                        Forms\Components\Textarea::make('description')
                            ->columnSpanFull()
                            ->helperText('Optional description of what this role can do'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Company Assignment')
                    ->schema([
                Forms\Components\Select::make('company_id')
                    ->label('Company')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload()
                    ->default(fn () => auth()->user()->company_id ?? null)
                    ->helperText('Select the company this role belongs to. Leave blank for system-wide roles (super admin only).'),
                    ])
                    ->columns(1)
                    ->visible(fn () => auth()->user()->can('view_all_data')),

                Forms\Components\Section::make('Company Information')
                    ->schema([
                        Forms\Components\Placeholder::make('company_info')
                            ->label('Company')
                            ->content(fn () => auth()->user()->company->name ?? 'No company assigned')
                            ->helperText('This role will be created for your company. Only super admins can create roles for other companies.'),
                    ])
                    ->columns(1)
                    ->visible(fn () => !auth()->user()->can('view_all_data')),

                Forms\Components\Section::make('Permissions')
                    ->schema([
                        Forms\Components\CheckboxList::make('permissions')
                            ->label('Role Permissions')
                            ->options(function ($record) {
                                // Load permissions with proper error handling
                                try {
                                    // Use the role's guard_name, or default to 'web' for new roles
                                    $guardName = $record?->guard_name ?? 'web';
                                    
                                    // Debug: Log the query
                                    \Log::info('RoleResource - Loading permissions', [
                                        'guard_name' => $guardName,
                                        'record_id' => $record?->id
                                    ]);
                                    
                                    $query = Permission::where('guard_name', $guardName)
                                        ->select('name', 'display_name', 'category')
                                        ->orderBy('category')
                                        ->orderBy('display_name');
                                    
                                    // Hide VIEW_ALL_DATA permission from users without VIEW_ALL_DATA permission
                                    if (auth()->check() && !auth()->user()->can('view_all_data')) {
                                        $query->where('name', '!=', 'view_all_data');
                                    }
                                    
                                    $permissions = $query->get();
                                    
                                    \Log::info('RoleResource - Found permissions', [
                                        'count' => $permissions->count(),
                                        'permissions' => $permissions->pluck('name')->toArray()
                                    ]);
                                    
                                    $options = [];
                                    foreach ($permissions as $permission) {
                                        $label = $permission->display_name ?? ucfirst(str_replace('_', ' ', $permission->name));
                                        $options[$permission->name] = $label;
                                    }
                                    
                                    return $options;
                                } catch (\Exception $e) {
                                    // Fallback to static list if database query fails
                                    $fallbackPermissions = [
                                        'create_sale' => 'Create Sale',
                                        'edit_sale' => 'Edit Sale',
                                        'view_sales' => 'View Sales',
                                        'create_product' => 'Create Product',
                                        'edit_product' => 'Edit Product',
                                        'view_products' => 'View Products',
                                        'create_product_tax_category' => 'Create Product Tax Category',
                                        'edit_product_tax_category' => 'Edit Product Tax Category',
                                        'delete_product_tax_category' => 'Delete Product Tax Category',
                                        'view_product_tax_categories' => 'View Product Tax Categories',
                                        'manage_users' => 'Manage Users',
                                        'view_company_data' => 'View Company Data (All Branches)',
                                        'view_branch_data' => 'View Branch Data (Own Branch Only)',
                                    ];
                                    
                                    // Add VIEW_ALL_DATA only for users with VIEW_ALL_DATA permission
                                    if (auth()->check() && auth()->user()->can('view_all_data')) {
                                        $fallbackPermissions['view_all_data'] = 'View All Data (All Companies)';
                                    }
                                    
                                    return $fallbackPermissions;
                                }
                            })
                            ->columns(2)
                            ->searchable()
                            ->bulkToggleable()
                            ->helperText('Select the permissions this role should have.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('display_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('company.name')
                    ->label('Company')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->toggleable(isToggledHiddenByDefault: !auth()->user()->can('view_all_data')),
                Tables\Columns\TextColumn::make('description')
                    ->searchable()
                    ->limit(50)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('permissions_count')
                    ->label('Permissions')
                    ->getStateUsing(fn ($record) => $record->permissions->count())
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('users_count')
                    ->label('Users')
                    ->getStateUsing(fn ($record) => $record->users()->count())
                    ->badge()
                    ->color('info'),
                Tables\Columns\IconColumn::make('is_default')
                    ->label('Default Role')
                    ->boolean()
                    ->getStateUsing(fn (Role $record): bool => $record->isDefaultRole())
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Company')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'default' => 'Default Roles',
                        'custom' => 'Custom Roles',
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['value'] === 'default') {
                            return $query->whereIn('name', Role::getDefaultRoleNames());
                        } elseif ($data['value'] === 'custom') {
                            return $query->whereNotIn('name', Role::getDefaultRoleNames());
                        }
                        return $query;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn (Role $record): bool => !$record->isDefaultRole() && $record->users()->count() === 0),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn ($records) => $records && $records->every(fn (Role $record) => !$record->isDefaultRole() && $record->users()->count() === 0)),
                ]),
            ])
            ->defaultSort('name')
            ->defaultPaginationPageOption(10);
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
            'index' => \App\Interfaces\Filament\Resources\RoleResource\Pages\ListRoles::route('/'),
            'create' => \App\Interfaces\Filament\Resources\RoleResource\Pages\CreateRole::route('/create'),
            'edit' => \App\Interfaces\Filament\Resources\RoleResource\Pages\EditRole::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'company:id,name',
                'permissions:id,name'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all roles
            if ($user->can('view_all_data')) {
                return $query;
            }
            
            // Regular users can only see roles from their company
            if ($user->company_id) {
                $query->where('company_id', $user->company_id);
                
                // Hide company_admin role from company_admin users
                if ($user->hasRole('company_admin')) {
                    $query->where('name', '!=', 'company_admin');
                }
            }
        }
        
        return $query;
    }
}
