<?php

namespace App\Interfaces\Filament\Pages;

use App\Application\Admin\Services\AdminSettingsService;
use App\Domain\User\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    
    protected static string $view = 'filament.pages.settings';
    
    protected static ?string $title = 'Settings';
    
    protected static ?string $navigationLabel = 'Settings';
    
    protected static ?int $navigationSort = 101;
    
    protected static ?string $navigationGroup = 'Account';
    
    public ?array $data = [];
    
    public User $user;
    
    protected ?AdminSettingsService $adminSettingsService = null;
    
    protected function getAdminSettingsService(): AdminSettingsService
    {
        if ($this->adminSettingsService === null) {
            $this->adminSettingsService = app(AdminSettingsService::class);
        }
        return $this->adminSettingsService;
    }
    
    public static function canAccess(): bool
    {
        return auth()->check();
    }
    
    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }
    
    public function mount(): void
    {
        $this->user = Auth::user();
        $this->form->fill($this->getAdminSettingsService()->getAdminSettings($this->user));
    }
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Notifications')
                    ->description('Configure your notification preferences')
                    ->icon('heroicon-o-bell')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('notifications_email')
                                    ->label('Email Notifications')
                                    ->helperText('Receive notifications via email')
                                    ->default(true),
                                
                                Toggle::make('notifications_push')
                                    ->label('Push Notifications')
                                    ->helperText('Receive push notifications in the app')
                                    ->default(true),
                            ]),
                    ]),
                
                Section::make('Appearance')
                    ->description('Customize the look and feel of the application')
                    ->icon('heroicon-o-paint-brush')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('theme')
                                    ->label('Theme')
                                    ->options([
                                        'light' => 'Light',
                                        'dark' => 'Dark',
                                        'auto' => 'Auto (System)',
                                    ])
                                    ->default('light')
                                    ->helperText('Choose your preferred theme'),
                                
                                Select::make('dashboard_layout')
                                    ->label('Dashboard Layout')
                                    ->options([
                                        'grid' => 'Grid View',
                                        'list' => 'List View',
                                        'table' => 'Table View',
                                    ])
                                    ->default('grid')
                                    ->helperText('How to display dashboard items'),
                                
                                TextInput::make('items_per_page')
                                    ->label('Items Per Page')
                                    ->numeric()
                                    ->minValue(10)
                                    ->maxValue(100)
                                    ->default(20)
                                    ->helperText('Number of items to show per page'),
                                
                                TextInput::make('auto_logout_minutes')
                                    ->label('Auto Logout (minutes)')
                                    ->numeric()
                                    ->minValue(5)
                                    ->maxValue(480)
                                    ->default(30)
                                    ->helperText('Automatically logout after inactivity'),
                            ]),
                    ]),
                
                Section::make('Localization')
                    ->description('Date, time, and currency formatting')
                    ->icon('heroicon-o-globe-alt')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('currency_display')
                                    ->label('Currency Display')
                                    ->options([
                                        'symbol' => 'Symbol ($)',
                                        'code' => 'Code (USD)',
                                        'name' => 'Name (US Dollar)',
                                    ])
                                    ->default('symbol')
                                    ->helperText('How to display currency values'),
                                
                                TextInput::make('date_format')
                                    ->label('Date Format')
                                    ->placeholder('Y-m-d')
                                    ->default('Y-m-d')
                                    ->helperText('PHP date format (e.g., Y-m-d, d/m/Y)'),
                                
                                TextInput::make('time_format')
                                    ->label('Time Format')
                                    ->placeholder('H:i')
                                    ->default('H:i')
                                    ->helperText('PHP time format (e.g., H:i, h:i A)'),
                            ]),
                    ]),
                
                Section::make('Admin Interface')
                    ->description('Admin panel interface preferences')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('admin_sidebar_collapsed')
                                    ->label('Collapsed Sidebar')
                                    ->helperText('Start with sidebar collapsed by default')
                                    ->default(false),
                                
                                Toggle::make('admin_compact_mode')
                                    ->label('Compact Mode')
                                    ->helperText('Use compact mode for tables and forms')
                                    ->default(false),
                                
                                Toggle::make('admin_show_help_tooltips')
                                    ->label('Show Help Tooltips')
                                    ->helperText('Display helpful tooltips throughout the interface')
                                    ->default(true),
                                
                                Toggle::make('admin_show_activity_log')
                                    ->label('Show Activity Log')
                                    ->helperText('Display activity log widget on dashboard')
                                    ->default(true),
                            ]),
                    ]),
                
                Section::make('Dashboard & Performance')
                    ->description('Dashboard and system performance settings')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('admin_auto_refresh_dashboard')
                                    ->label('Auto Refresh Dashboard')
                                    ->helperText('Automatically refresh dashboard data')
                                    ->default(false),
                                
                                TextInput::make('admin_refresh_interval')
                                    ->label('Refresh Interval (seconds)')
                                    ->numeric()
                                    ->minValue(10)
                                    ->maxValue(300)
                                    ->default(30)
                                    ->helperText('How often to refresh dashboard data'),
                                
                                Toggle::make('admin_show_system_stats')
                                    ->label('Show System Statistics')
                                    ->helperText('Display system performance statistics')
                                    ->default(true),
                                
                                Toggle::make('admin_bulk_operations')
                                    ->label('Enable Bulk Operations')
                                    ->helperText('Allow bulk operations on resources')
                                    ->default(true),
                            ]),
                    ]),
                
                Section::make('Data & Export')
                    ->description('Data export and management preferences')
                    ->icon('heroicon-o-document-arrow-down')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('admin_export_format')
                                    ->label('Default Export Format')
                                    ->options([
                                        'xlsx' => 'Excel (.xlsx)',
                                        'csv' => 'CSV (.csv)',
                                        'pdf' => 'PDF (.pdf)',
                                    ])
                                    ->default('xlsx')
                                    ->helperText('Default format for data exports'),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }
    
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('resetAll')
                ->label('Reset to Defaults')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Reset All Settings')
                ->modalDescription('Are you sure you want to reset all settings to their default values? This action cannot be undone.')
                ->action(function (): void {
                    $this->getAdminSettingsService()->resetAllAdminSettings($this->user);
                    $this->form->fill($this->getAdminSettingsService()->getAdminSettings($this->user));
                    
                    Notification::make()
                        ->title('All settings reset to defaults')
                        ->success()
                        ->send();
                }),
        ];
    }
    
    public function save(): void
    {
        try {
            $data = $this->form->getState();
            
            // Ensure we have the latest user instance
            $this->user->refresh();
            
            // Validate and sanitize data
            $validatedData = $this->validateSettingsData($data);
            
            // Save settings
            $this->getAdminSettingsService()->setAdminSettings($this->user, $validatedData);
            
            // Refresh user data to get updated preferences
            $this->user->refresh();
            
            // Re-fill form with saved settings
            $updatedSettings = $this->getAdminSettingsService()->getAdminSettings($this->user);
            $this->form->fill($updatedSettings);
            
            // If sidebar setting was changed, inject script to update localStorage
            if (isset($validatedData['admin_sidebar_collapsed'])) {
                $this->dispatch('sidebar-setting-changed', [
                    'collapsed' => $validatedData['admin_sidebar_collapsed']
                ]);
            }
            
            Notification::make()
                ->title('Settings saved successfully')
                ->body('Please refresh the page to see sidebar changes take effect.')
                ->success()
                ->send();
        } catch (\Exception $e) {
            \Log::error('Settings save error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data ?? []
            ]);
            
            Notification::make()
                ->title('Error saving settings')
                ->body('An error occurred while saving your settings. Please try again.')
                ->danger()
                ->send();
        }
    }
    
    /**
     * Validate and sanitize settings data
     */
    protected function validateSettingsData(array $data): array
    {
        $service = $this->getAdminSettingsService();
        $validated = [];
        
        foreach ($data as $key => $value) {
            if (isset(AdminSettingsService::SETTINGS[$key])) {
                $config = AdminSettingsService::SETTINGS[$key];
                $type = $config['type'];
                
                // Ensure proper type casting
                switch ($type) {
                    case 'boolean':
                        $validated[$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;
                        break;
                    case 'integer':
                        $validated[$key] = (int) $value;
                        break;
                    case 'string':
                        $validated[$key] = (string) $value;
                        break;
                    default:
                        $validated[$key] = $value;
                }
            }
        }
        
        return $validated;
    }
}
