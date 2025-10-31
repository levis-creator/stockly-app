<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\User\Services\ProfileService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Requests\UpdateProfileRequest;
use App\Interfaces\Http\Requests\ChangePasswordRequest;
use App\Interfaces\Http\Requests\UpdatePreferencesRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function __construct(
        private ProfileService $profileService
    ) {}

    /**
     * Get current user profile
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $profile = $this->profileService->getProfile($user);

        return response()->json([
            'success' => true,
            'data' => $profile,
            'message' => 'Profile retrieved successfully',
        ]);
    }

    /**
     * Update user profile
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $updatedUser = $this->profileService->updateProfile($user, $request->validated());

        return response()->json([
            'success' => true,
            'data' => $this->profileService->getProfile($updatedUser),
            'message' => 'Profile updated successfully',
        ]);
    }

    /**
     * Change user password
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        
        $success = $this->profileService->updatePassword(
            $user,
            $request->current_password,
            $request->new_password
        );

        if (!$success) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ]);
    }

    /**
     * Upload user avatar
     */
    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = $request->user();
        $avatarUrl = $this->profileService->updateAvatar($user, $request->file('avatar'));

        return response()->json([
            'success' => true,
            'data' => [
                'avatar_url' => $avatarUrl,
            ],
            'message' => 'Avatar uploaded successfully',
        ]);
    }

    /**
     * Delete user avatar
     */
    public function deleteAvatar(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->profileService->deleteAvatar($user);

        return response()->json([
            'success' => true,
            'message' => 'Avatar deleted successfully',
        ]);
    }

    /**
     * Get user preferences
     */
    public function getPreferences(Request $request): JsonResponse
    {
        $user = $request->user();
        $preferences = $this->profileService->getPreferences($user);

        return response()->json([
            'success' => true,
            'data' => $preferences,
            'message' => 'Preferences retrieved successfully',
        ]);
    }

    /**
     * Update user preferences
     */
    public function updatePreferences(UpdatePreferencesRequest $request): JsonResponse
    {
        $user = $request->user();
        $updatedUser = $this->profileService->updatePreferences($user, $request->validated());

        return response()->json([
            'success' => true,
            'data' => $this->profileService->getPreferences($updatedUser),
            'message' => 'Preferences updated successfully',
        ]);
    }
}
