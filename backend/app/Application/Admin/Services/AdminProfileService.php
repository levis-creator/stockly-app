<?php

namespace App\Application\Admin\Services;

use App\Domain\User\Models\User;
use App\Infrastructure\Storage\ImageStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminProfileService
{
    public function __construct(
        private ImageStorageService $imageStorageService
    ) {}

    /**
     * Get admin profile information
     */
    public function getProfile(User $admin): array
    {
        return [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => $admin->phone,
            'avatar_url' => $admin->avatar_url,
            'is_active' => $admin->is_active,
            'timezone' => $admin->timezone,
            'language' => $admin->language,
            'preferences' => $admin->preferences ?? [],
            'last_login_at' => $admin->last_login_at,
            'roles' => $admin->roles->pluck('name')->toArray(),
        ];
    }

    /**
     * Update admin profile information
     */
    public function updateProfile(User $admin, array $data): User
    {
        $allowedFields = ['name', 'phone', 'timezone', 'language', 'preferences'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $admin->$field = $data[$field];
            }
        }

        $admin->save();

        return $admin->fresh();
    }

    /**
     * Update admin password
     */
    public function updatePassword(User $admin, string $currentPassword, string $newPassword): bool
    {
        if (!Hash::check($currentPassword, $admin->password)) {
            return false;
        }

        $admin->password = Hash::make($newPassword);
        $admin->save();

        return true;
    }

    /**
     * Upload and update admin avatar
     */
    public function updateAvatar(User $admin, UploadedFile $file): string
    {
        // Delete old avatar if exists
        if ($admin->avatar_url) {
            $this->deleteAvatarFile($admin->avatar_url);
        }

        // Generate unique filename
        $filename = 'admin-avatars/' . $admin->id . '_' . time() . '.' . $file->getClientOriginalExtension();

        // Process and store image
        $avatarUrl = $this->imageStorageService->storeAndProcessImage(
            $file,
            $filename,
            [
                'width' => 200,
                'height' => 200,
                'fit' => 'crop',
                'quality' => 85,
            ]
        );

        // Update admin avatar
        $admin->avatar_url = $avatarUrl;
        $admin->save();

        return $avatarUrl;
    }

    /**
     * Delete admin avatar
     */
    public function deleteAvatar(User $admin): bool
    {
        if (!$admin->avatar_url) {
            return true;
        }

        $deleted = $this->deleteAvatarFile($admin->avatar_url);
        
        if ($deleted) {
            $admin->avatar_url = null;
            $admin->save();
        }

        return $deleted;
    }

    /**
     * Delete avatar file from storage
     */
    private function deleteAvatarFile(string $avatarUrl): bool
    {
        try {
            // Extract filename from URL
            $filename = basename(parse_url($avatarUrl, PHP_URL_PATH));
            $filePath = 'admin-avatars/' . $filename;
            
            if (Storage::exists($filePath)) {
                return Storage::delete($filePath);
            }
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin(User $admin): void
    {
        $admin->last_login_at = now();
        $admin->save();
    }

    /**
     * Get admin preferences
     */
    public function getPreferences(User $admin): array
    {
        return $admin->preferences ?? [];
    }

    /**
     * Update admin preferences
     */
    public function updatePreferences(User $admin, array $preferences): User
    {
        $currentPreferences = $admin->preferences ?? [];
        $admin->preferences = array_merge($currentPreferences, $preferences);
        $admin->save();

        return $admin->fresh();
    }
}





