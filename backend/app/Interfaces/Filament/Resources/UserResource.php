<?php

namespace App\Interfaces\Filament\Resources;

use App\Application\User\Services\PermissionService;
use App\Domain\Branch\Models\Branch;
use App\Domain\Company\Models\Company;
use App\Domain\User\Enums\UserRole;
use App\Domain\User\Models\Role;
use App\Domain\User\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?int $navigationSort = 1;

    protected static ?int $navigationGroupSort = 20;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Users';
    }

    public static function getModelLabel(): string
    {
        return 'User';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Users';
    }


    public static function getDescription(): string
    {
        return 'Manage system users, roles, and permissions. Create user accounts, assign roles, set branch access, and control system permissions. Essential for multi-user access control and security management.';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('User Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(20)
                            ->helperText('Optional phone number'),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->dehydrated(fn ($state) => filled($state))
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->helperText('Leave empty to keep current password (when editing)')
                            ->visible(fn (string $operation): bool => $operation === 'create' || auth()->user()->hasRole('super_admin')),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Inactive users cannot log in'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Profile Settings')
                    ->schema([
                        Forms\Components\FileUpload::make('avatar_url')
                            ->label('Avatar')
                            ->image()
                            ->directory('avatars')
                            ->visibility('public')
                            ->helperText('Upload a profile picture (max 2MB)'),
                        Forms\Components\Select::make('timezone')
                            ->label('Timezone')
                            ->options([
                                'UTC' => 'UTC',
                                'Africa/Nairobi' => 'Nairobi (EAT)',
                                'Africa/Cairo' => 'Cairo (EET)',
                                'Europe/London' => 'London (GMT)',
                                'America/New_York' => 'New York (EST)',
                                'America/Los_Angeles' => 'Los Angeles (PST)',
                            ])
                            ->default('UTC')
                            ->searchable(),
                        Forms\Components\Select::make('language')
                            ->label('Language')
                            ->options([
                                'en' => 'English',
                                'sw' => 'Swahili',
                                'fr' => 'French',
                                'ar' => 'Arabic',
                            ])
                            ->default('en')
                            ->searchable(),
                        Forms\Components\KeyValue::make('preferences')
                            ->label('User Preferences')
                            ->helperText('Custom user preferences (key-value pairs)')
                            ->addActionLabel('Add Preference')
                            ->keyLabel('Key')
                            ->valueLabel('Value'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Company & Branch Assignment')
                    ->schema([
                        Forms\Components\Select::make('company_id')
                            ->label('Company')
                            ->relationship('company', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (callable $set) => $set('branch_id', null))
                            ->default(fn () => auth()->user()->company_id ?? null)
                            ->hidden(fn () => !auth()->user()->can('view_all_data'))
                            ->helperText('Select the company this user belongs to'),
                        Forms\Components\Select::make('branch_id')
                            ->label('Branch')
                            ->relationship(
                                name: 'branch',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query, callable $get) {
                                    $companyId = $get('company_id') ?? auth()->user()->company_id;
                                    return $query->where('company_id', $companyId);
                                }
                            )
                            ->searchable()
                            ->preload()
                            ->default(fn () => auth()->user()->branch_id ?? null)
                            ->hidden(fn () => !auth()->user()->can('view_all_data'))
                            ->placeholder('Select a branch (optional)')
                            ->helperText('Leave empty to allow access to all branches in the company'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Role Assignment')
                    ->schema([
                        Forms\Components\Select::make('spatie_role_id')
                            ->label('Role')
                            ->options(function (callable $get) {
                                $companyId = $get('company_id');
                                if (!$companyId) {
                                    return [];
                                }
                                
                                return Role::forCompany($companyId)
                                    ->get()
                                    ->mapWithKeys(fn ($role) => [$role->id => $role->display_name . ' - ' . $role->description]);
                            })
                            ->getOptionLabelUsing(function ($value) {
                                if (!$value) {
                                    return null;
                                }
                                
                                $role = Role::find($value);
                                return $role ? $role->display_name . ' - ' . $role->description : $value;
                            })
                            ->searchable()
                            ->preload()
                            ->helperText('Select the role that defines this user\'s permissions. Only roles from the selected company are shown.')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Permissions Preview')
                    ->schema([
                        Forms\Components\View::make('filament.forms.components.permissions-preview')
                            ->viewData(function (callable $get) {
                                $roleId = $get('spatie_role_id');
                                if (!$roleId) {
                                    return ['state' => 'no_role'];
                                }
                                
                                $role = Role::with('permissions')->find($roleId);
                                if (!$role) {
                                    return ['state' => 'role_not_found'];
                                }
                                
                                $permissions = $role->permissions->groupBy('category');
                                if ($permissions->isEmpty()) {
                                    return ['state' => 'no_permissions'];
                                }
                                
                                return [
                                    'state' => 'permissions',
                                    'permissions' => $permissions
                                ];
                            })
                            ->columnSpanFull(),
                    ])
                    ->visible(fn (callable $get) => filled($get('spatie_role_id'))),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('company.name')
                    ->label('Company')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: !auth()->user()->can('view_all_data'))
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Branch')
                    ->searchable()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('All Branches')
                    ->badge()
                    ->color('info')
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                Tables\Columns\TextColumn::make('role_display')
                    ->label('Role')
                    ->getStateUsing(function (User $record): string {
                        // Get spatie role first, fallback to enum role
                        $spatieRole = $record->roles->first();
                        if ($spatieRole) {
                            return $spatieRole->display_name ?? $spatieRole->name;
                        }
                        
                        return $record->role?->value ?? 'No Role';
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Company Administrator' => 'danger',
                        'Manager' => 'warning',
                        'Cashier' => 'success',
                        'Inventory Staff' => 'info',
                        'Super Administrator' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('avatar_url')
                    ->label('Avatar')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-avatar.png'))
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->toggleable()
                    ->placeholder('No phone'),
                Tables\Columns\TextColumn::make('timezone')
                    ->label('Timezone')
                    ->badge()
                    ->color('info')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('language')
                    ->label('Language')
                    ->badge()
                    ->color('success')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('last_login_at')
                    ->label('Last Login')
                    ->dateTime()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('Never'),
                Tables\Columns\TextColumn::make('permissions_count')
                    ->label('Permissions')
                    ->getStateUsing(function (User $record): int {
                        // Use eager loaded permissions to avoid N+1 queries
                        $directPermissions = $record->permissions->count();
                        $rolePermissions = $record->roles->sum(function ($role) {
                            return $role->permissions->count();
                        });
                        return $directPermissions + $rolePermissions;
                    })
                    ->badge()
                    ->color('success')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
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
                Tables\Filters\SelectFilter::make('branch_id')
                    ->label('Branch')
                    ->relationship('branch', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()->can('view_all_data') || auth()->user()->can('view_company_data')),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->placeholder('All users')
                    ->trueLabel('Active users only')
                    ->falseLabel('Inactive users only'),
                Tables\Filters\SelectFilter::make('role')
                    ->label('Legacy Role')
                    ->options(UserRole::class),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('reset_password')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Reset User Password')
                    ->modalDescription(fn (User $record): string => "Are you sure you want to reset the password for {$record->name}? A new temporary password will be generated and displayed once.")
                    ->action(function (User $record) {
                        // Generate a secure random password
                        $newPassword = \Illuminate\Support\Str::random(12);
                        
                        // Update user password
                        $record->update([
                            'password' => Hash::make($newPassword),
                        ]);
                        
                        // Show notification with the new password
                        \Filament\Notifications\Notification::make()
                            ->title('Password Reset Successfully')
                            ->body("New password for {$record->name}: **{$newPassword}**\n\nPlease save this password securely. It will not be shown again.")
                            ->success()
                            ->persistent()
                            ->send();
                    })
                    ->visible(fn (): bool => auth()->user()->can('manage_users')),
                Tables\Actions\Action::make('sync_role')
                    ->label('Sync Role')
                    ->icon('heroicon-o-arrow-path')
                    ->action(function (User $record) {
                        $record->syncEnumRoleWithSpatie();
                    })
                    ->requiresConfirmation()
                    ->modalDescription('This will sync the user\'s enum role with their spatie role assignment.')
                    ->visible(fn (User $record): bool => $record->role !== null),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => true]))
                        ->requiresConfirmation(),
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => false]))
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->defaultPaginationPageOption(10)
            ->headerActions([
                Tables\Actions\Action::make('debug_current_user')
                    ->label('Debug Current User')
                    ->action(function () {
                        $user = auth()->user();
                        \Filament\Notifications\Notification::make()
                            ->title('Current User Debug')
                            ->body("Email: {$user->email}\nCompany: {$user->company_id}\nRoles: " . implode(', ', $user->roles->pluck('name')->toArray()))
                            ->info()
                            ->send();
                    })
                    ->visible(fn () => auth()->user()->can('view_all_data')),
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
            'index' => \App\Interfaces\Filament\Resources\UserResource\Pages\ListUsers::route('/'),
            'create' => \App\Interfaces\Filament\Resources\UserResource\Pages\CreateUser::route('/create'),
            'view' => \App\Interfaces\Filament\Resources\UserResource\Pages\ViewUser::route('/{record}'),
            'edit' => \App\Interfaces\Filament\Resources\UserResource\Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with([
                'company:id,name',
                'branch:id,name',
                'roles:id,name,display_name',
                'roles.permissions:id,name',
                'permissions:id,name'
            ]);
        
        // Apply scoping based on user permissions
        if (auth()->check()) {
            $user = auth()->user();
            
            // Users with VIEW_ALL_DATA permission can see all users
            if ($user->can('view_all_data')) {
                return $query;
            }
            
            // Users with VIEW_COMPANY_DATA permission can see all users in their company
            if ($user->can('view_company_data')) {
                if ($user->company_id) {
                    $query->where('company_id', $user->company_id);
                }
                $query->where('id', '!=', $user->id);
                return $query;
            }
            
            // Users with only VIEW_BRANCH_DATA permission are scoped to their branch
            if ($user->branch_id) {
                $query->where('branch_id', $user->branch_id);
            } elseif ($user->company_id) {
                $query->where('company_id', $user->company_id);
            }
            
            // Hide current user from the list
            $query->where('id', '!=', $user->id);
        }
        
        return $query;
    }

}
