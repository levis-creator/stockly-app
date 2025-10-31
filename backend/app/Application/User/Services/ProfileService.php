<?php

namespace App\Application\User\Services;

use App\Domain\User\Models\User;
use App\Infrastructure\Storage\ImageStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function __construct(
        private ImageStorageService $imageStorageService
    ) {}

    /**
     * Get user profile with company and branch information
     */
    public function getProfile(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar_url' => $user->avatar_url,
            'role' => $user->role,
            'is_active' => $user->is_active,
            'timezone' => $user->timezone,
            'language' => $user->language,
            'preferences' => $user->preferences ?? [],
            'last_login_at' => $user->last_login_at,
            'company' => $user->company ? [
                'id' => $user->company->id,
                'name' => $user->company->name,
                'logo_url' => $user->company->logo_url,
            ] : null,
            'branch' => $user->branch ? [
                'id' => $user->branch->id,
                'name' => $user->branch->name,
                'address' => $user->branch->address,
            ] : null,
        ];
    }

    /**
     * Update user profile information
     */
    public function updateProfile(User $user, array $data): User
    {
        $allowedFields = ['name', 'phone', 'timezone', 'language', 'preferences'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $user->$field = $data[$field];
            }
        }

        $user->save();

        return $user->fresh();
    }

    /**
     * Update user password
     */
    public function updatePassword(User $user, string $currentPassword, string $newPassword): bool
    {
        if (!Hash::check($currentPassword, $user->password)) {
            return false;
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        return true;
    }

    /**
     * Upload and update user avatar
     */
    public function updateAvatar(User $user, UploadedFile $file): string
    {
        // Delete old avatar if exists
        if ($user->avatar_url) {
            $this->deleteAvatar($user->avatar_url);
        }

        // Generate unique filename
        $filename = 'avatars/' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();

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

        // Update user avatar
        $user->avatar_url = $avatarUrl;
        $user->save();

        return $avatarUrl;
    }

    /**
     * Delete user avatar
     */
    public function deleteAvatar(User $user): bool
    {
        if (!$user->avatar_url) {
            return true;
        }

        $deleted = $this->deleteAvatarFile($user->avatar_url);
        
        if ($deleted) {
            $user->avatar_url = null;
            $user->save();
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
            $filePath = 'avatars/' . $filename;
            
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
    public function updateLastLogin(User $user): void
    {
        $user->last_login_at = now();
        $user->save();
    }

    /**
     * Get user preferences
     */
    public function getPreferences(User $user): array
    {
        return $user->preferences ?? [];
    }

    /**
     * Update user preferences
     */
    public function updatePreferences(User $user, array $preferences): User
    {
        $currentPreferences = $user->preferences ?? [];
        $user->preferences = array_merge($currentPreferences, $preferences);
        $user->save();

        return $user->fresh();
    }
}
