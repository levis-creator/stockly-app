<?php

namespace App\Interfaces\Http\Controllers\Api;

use App\Application\User\Services\SettingsService;
use App\Http\Controllers\Controller;
use App\Interfaces\Http\Requests\UpdateSettingsRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(
        private SettingsService $settingsService
    ) {}

    /**
     * Get all user settings
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $settings = $this->settingsService->getUserSettings($user);

        return response()->json([
            'success' => true,
            'data' => $settings,
            'message' => 'Settings retrieved successfully',
        ]);
    }

    /**
     * Get a specific user setting
     */
    public function show(Request $request, string $key): JsonResponse
    {
        $user = $request->user();
        $value = $this->settingsService->getUserSetting($user, $key);

        return response()->json([
            'success' => true,
            'data' => [
                'key' => $key,
                'value' => $value,
            ],
            'message' => 'Setting retrieved successfully',
        ]);
    }

    /**
     * Update user settings
     */
    public function update(UpdateSettingsRequest $request): JsonResponse
    {
        $user = $request->user();
        $settings = $this->settingsService->setUserSettings($user, $request->validated());

        return response()->json([
            'success' => true,
            'data' => $this->settingsService->getUserSettings($user),
            'message' => 'Settings updated successfully',
        ]);
    }

    /**
     * Update a specific setting
     */
    public function updateSetting(Request $request, string $key): JsonResponse
    {
        $request->validate([
            'value' => 'required',
        ]);

        $user = $request->user();
        
        if (!$this->settingsService->validateSettingValue($key, $request->value)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid value for setting',
            ], 422);
        }

        $this->settingsService->setUserSetting($user, $key, $request->value);

        return response()->json([
            'success' => true,
            'data' => [
                'key' => $key,
                'value' => $this->settingsService->getUserSetting($user, $key),
            ],
            'message' => 'Setting updated successfully',
        ]);
    }

    /**
     * Reset a setting to default
     */
    public function resetSetting(Request $request, string $key): JsonResponse
    {
        $user = $request->user();
        $success = $this->settingsService->resetUserSetting($user, $key);

        if (!$success) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid setting key',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'key' => $key,
                'value' => $this->settingsService->getUserSetting($user, $key),
            ],
            'message' => 'Setting reset to default successfully',
        ]);
    }

    /**
     * Reset all settings to defaults
     */
    public function resetAll(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->settingsService->resetAllUserSettings($user);

        return response()->json([
            'success' => true,
            'data' => $this->settingsService->getUserSettings($user),
            'message' => 'All settings reset to defaults successfully',
        ]);
    }

    /**
     * Get available settings with descriptions
     */
    public function available(Request $request): JsonResponse
    {
        $availableSettings = $this->settingsService->getAvailableSettings();

        return response()->json([
            'success' => true,
            'data' => $availableSettings,
            'message' => 'Available settings retrieved successfully',
        ]);
    }
}
