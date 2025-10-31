<?php

namespace App\Interfaces\Filament\Pages;

use App\Application\Admin\Services\AdminProfileService;
use App\Domain\User\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Grid;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserProfile extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    
    protected static string $view = 'filament.pages.profile';
    
    protected static ?string $title = 'My Profile';
    
    protected static ?string $navigationLabel = 'Profile';
    
    protected static ?int $navigationSort = 100;
    
    protected static ?string $navigationGroup = 'Account';
    
    public ?array $data = [];
    
    public User $user;
    
    protected ?AdminProfileService $adminProfileService = null;
    
    protected function getAdminProfileService(): AdminProfileService
    {
        if ($this->adminProfileService === null) {
            $this->adminProfileService = app(AdminProfileService::class);
        }
        return $this->adminProfileService;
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
        $this->form->fill([
            'name' => $this->user->name,
            'email' => $this->user->email,
            'phone' => $this->user->phone ?? '',
            'timezone' => $this->user->timezone ?? 'UTC',
            'language' => $this->user->language ?? 'en',
            'preferences' => $this->user->preferences ?? [],
            'avatar_url' => $this->user->avatar_url,
        ]);
    }
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Personal Information')
                    ->description('Update your personal information and contact details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->label('Full Name'),
                                
                                TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255)
                                    ->label('Email Address')
                                    ->disabled(), // Email should not be editable
                                
                                TextInput::make('phone')
                                    ->tel()
                                    ->maxLength(20)
                                    ->label('Phone Number')
                                    ->placeholder('+1234567890'),
                                
                                FileUpload::make('avatar_url')
                                    ->label('Profile Picture')
                                    ->image()
                                    ->directory('avatars')
                                    ->visibility('public')
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '1:1',
                                    ])
                                    ->maxSize(2048)
                                    ->helperText('Upload a profile picture (max 2MB)')
                                    ->disk('public')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
                            ]),
                    ]),
                
                Section::make('Localization')
                    ->description('Set your timezone and language preferences')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('timezone')
                                    ->label('Timezone')
                                    ->options([
                                        'UTC' => 'UTC',
                                        'Africa/Nairobi' => 'Nairobi (EAT)',
                                        'Africa/Cairo' => 'Cairo (EET)',
                                        'Europe/London' => 'London (GMT)',
                                        'America/New_York' => 'New York (EST)',
                                        'America/Los_Angeles' => 'Los Angeles (PST)',
                                        'Asia/Tokyo' => 'Tokyo (JST)',
                                        'Asia/Shanghai' => 'Shanghai (CST)',
                                    ])
                                    ->searchable()
                                    ->default('UTC'),
                                
                                Select::make('language')
                                    ->label('Language')
                                    ->options([
                                        'en' => 'English',
                                        'sw' => 'Swahili',
                                        'fr' => 'French',
                                        'ar' => 'Arabic',
                                        'es' => 'Spanish',
                                        'de' => 'German',
                                    ])
                                    ->searchable()
                                    ->default('en'),
                            ]),
                    ]),
                
                Section::make('Preferences')
                    ->description('Custom preferences and settings')
                    ->schema([
                        KeyValue::make('preferences')
                            ->label('User Preferences')
                            ->helperText('Add custom key-value preferences')
                            ->addActionLabel('Add Preference')
                            ->keyLabel('Key')
                            ->valueLabel('Value')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ])
            ->statePath('data');
    }
    
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('changePassword')
                ->label('Change Password')
                ->icon('heroicon-o-key')
                ->form([
                    TextInput::make('current_password')
                        ->label('Current Password')
                        ->password()
                        ->required()
                        ->currentPassword(),
                    
                    TextInput::make('new_password')
                        ->label('New Password')
                        ->password()
                        ->required()
                        ->minLength(8)
                        ->same('new_password_confirmation'),
                    
                    TextInput::make('new_password_confirmation')
                        ->label('Confirm New Password')
                        ->password()
                        ->required()
                        ->minLength(8),
                ])
                ->action(function (array $data): void {
                    $updated = $this->getAdminProfileService()->updatePassword(
                        $this->user,
                        $data['current_password'],
                        $data['new_password']
                    );
                    
                    if (!$updated) {
                        Notification::make()
                            ->title('Password update failed')
                            ->body('Current password is incorrect')
                            ->danger()
                            ->send();
                        return;
                    }
                    
                    Notification::make()
                        ->title('Password updated successfully')
                        ->success()
                        ->send();
                }),
        ];
    }
    
    public function save(): void
    {
        $data = $this->form->getState();
        
        // Handle avatar upload separately if a new file was uploaded
        // Filament FileUpload stores files automatically and returns the path(s)
        if (isset($data['avatar_url'])) {
            $avatarPath = is_array($data['avatar_url']) ? ($data['avatar_url'][0] ?? null) : $data['avatar_url'];
            
            if ($avatarPath) {
                // If avatar_path exists in storage, create UploadedFile from it
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($avatarPath)) {
                    $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($avatarPath);
                    if (file_exists($fullPath)) {
                        // Create temporary UploadedFile instance from stored file
                        $uploadedFile = new \Illuminate\Http\UploadedFile(
                            $fullPath,
                            basename($fullPath),
                            mime_content_type($fullPath),
                            null,
                            true
                        );
                        $this->getAdminProfileService()->updateAvatar($this->user, $uploadedFile);
                    } else {
                        // If it's already a URL, just update directly
                        $this->user->avatar_url = $avatarPath;
                        $this->user->save();
                    }
                } else {
                    // If path doesn't exist, might be a URL already
                    $this->user->avatar_url = $avatarPath;
                    $this->user->save();
                }
            }
            unset($data['avatar_url']);
        }
        
        // Update profile data
        $profileData = array_filter([
            'name' => $data['name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'timezone' => $data['timezone'] ?? null,
            'language' => $data['language'] ?? null,
            'preferences' => $data['preferences'] ?? null,
        ], fn($value) => $value !== null && $value !== '');
        
        if (!empty($profileData)) {
            $this->getAdminProfileService()->updateProfile($this->user, $profileData);
        }
        
        // Refresh user data
        $this->user->refresh();
        
        // Re-fill form with updated data
        $this->form->fill([
            'name' => $this->user->name,
            'email' => $this->user->email,
            'phone' => $this->user->phone ?? '',
            'timezone' => $this->user->timezone ?? 'UTC',
            'language' => $this->user->language ?? 'en',
            'preferences' => $this->user->preferences ?? [],
            'avatar_url' => $this->user->avatar_url,
        ]);
        
        Notification::make()
            ->title('Profile updated successfully')
            ->success()
            ->send();
    }
}
