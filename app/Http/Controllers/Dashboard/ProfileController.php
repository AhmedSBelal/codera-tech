<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\StaffProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

class ProfileController extends Controller
{
    /**
     * Show the profile page
     */
    public function show()
    {
        return view('dashboard.profile.index');
    }

    /**
     * Update user profile information
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            // 'language' => ['required', 'string', 'in:en,ar'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar && Storage::exists($user->avatar)) {
                    Storage::delete($user->avatar);
                }

                // Store new avatar
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $avatarPath;
            }

            // Update user information
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                // 'language' => $request->language,
                'updated_by' => $user->id,
                'avatar' => $user->avatar,
            ]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.profile_updated_success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.profile_update_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Verify current password
        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.current_password_incorrect'),
            ], 422);
        }

        try {
            $user->update([
                'password' => Hash::make($request->password),
                'updated_by' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.password_updated_success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.password_update_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Enable two-factor authentication
     */
    public function enableTwoFactor(Request $request, TwoFactorAuthenticationProvider $provider)
    {
        try {
            $user = $request->user();

            // Generate secret but don't save to user yet
            $secret = $provider->generateSecretKey();

            // Store in session temporarily (same as your approach)
            session(['temp_2fa_secret' => $secret]);

            // Manually create a temporary user instance for QR generation
            $tempUser = clone $user;
            $tempUser->forceFill([
                'two_factor_secret' => encrypt($secret),
            ]);

            // Generate QR code using Fortify's method
            $qrCodeSvg = $tempUser->twoFactorQrCodeSvg();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.two_factor_setup_initiated'),
                'qr_code' => $qrCodeSvg, // This will be proper SVG
                'setup_key' => $secret,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.two_factor_enable_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Confirm two-factor authentication setup
     */
    public function confirmTwoFactor(Request $request, TwoFactorAuthenticationProvider $provider)
    {
        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'size:6'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            $user = $request->user();

            // Get secret from session (your approach)
            $tempSecret = session('temp_2fa_secret');

            if (! $tempSecret) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.profile.controller.two_factor_session_expired'),
                ], 400);
            }

            // Verify the code
            if (! $provider->verify($tempSecret, $request->code, 1)) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.profile.controller.invalid_auth_code'),
                ], 422);
            }

            // NOW save to database permanently
            $user->forceFill([
                'two_factor_secret' => encrypt($tempSecret),
                'two_factor_confirmed_at' => now(),
            ])->save();

            // Generate recovery codes
            $user->replaceRecoveryCodes(
                collect(range(1, 8))->map(function () {
                    return \Illuminate\Support\Str::random(10).'-'.\Illuminate\Support\Str::random(10);
                })->toArray()
            );

            // Clear session
            session()->forget('temp_2fa_secret');

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.two_factor_confirmed_success'),
                'recovery_codes' => json_decode(decrypt($user->two_factor_recovery_codes)),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.two_factor_confirm_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Disable two-factor authentication
     */
    public function disableTwoFactor(Request $request, DisableTwoFactorAuthentication $disable)
    {
        try {
            $disable($request->user());

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.two_factor_disabled_success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.two_factor_disable_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Get recovery codes
     */
    public function getRecoveryCodes(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user->two_factor_recovery_codes) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.profile.controller.no_recovery_codes_found'),
                ], 404);
            }

            return response()->json([
                'success' => true,
                'recovery_codes' => json_decode(decrypt($user->two_factor_recovery_codes)),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.recovery_codes_retrieval_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Regenerate recovery codes
     */
    public function regenerateRecoveryCodes(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user->two_factor_secret) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.profile.controller.two_factor_not_enabled'),
                ], 400);
            }

            // Generate new recovery codes
            $user->replaceRecoveryCodes(
                collect(range(1, 8))->map(function () {
                    return \Illuminate\Support\Str::random(10).'-'.\Illuminate\Support\Str::random(10);
                })->toArray()
            );

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.recovery_codes_regenerated_success'),
                'recovery_codes' => json_decode(decrypt($user->two_factor_recovery_codes)),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.recovery_codes_regenerate_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Logout from other devices
     */
    public function logoutOtherDevices(Request $request)
    {
        try {
            $currentSessionId = $request->session()->getId();
            $userId = Auth::id();

            // Get all sessions for the current user except the current one
            $sessions = DB::table('sessions')
                ->where('user_id', $userId)
                ->where('id', '!=', $currentSessionId)
                ->get();

            // Delete all other sessions
            DB::table('sessions')
                ->where('user_id', $userId)
                ->where('id', '!=', $currentSessionId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.logout_other_devices_success', ['count' => $sessions->count()]),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.logout_other_devices_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Delete user account
     */
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'password' => ['required'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Verify password
        if (! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.password_incorrect'),
            ], 422);
        }

        try {
            // Delete avatar if exists
            if ($user->avatar && Storage::exists($user->avatar)) {
                Storage::delete($user->avatar);
            }

            // Soft delete the user
            $user->delete();

            // Logout the user
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.controller.account_deleted_success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.controller.account_delete_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }

    /**
     * Show staff profile for current user
     */
    public function showStaffProfile()
    {
        $user = Auth::user();
        $profile = $user->staffProfile;

        if (! $profile) {
            $profile = new StaffProfile;
            $profile->user_id = $user->id;
        }

        return view('dashboard.profile.staff-profile', compact('user', 'profile'));
    }

    /**
     * Update staff profile (user self-service)
     */
    public function updateStaffProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'job_title_ar' => ['required', 'string', 'max:255'],
            'job_title_en' => ['nullable', 'string', 'max:255'],
            'bio_ar' => ['required', 'string', 'max:2000'],
            'bio_en' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable'], // Remove array validation here, we'll process it manually
            'hire_date' => ['nullable', 'date'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            // Process skills manually
            $skills = [];
            if ($request->filled('skills')) {
                // Handle both string and JSON input
                if (is_string($request->skills)) {
                    $skillsData = json_decode($request->skills, true);
                    if (is_array($skillsData)) {
                        $skills = $skillsData;
                    }
                } elseif (is_array($request->skills)) {
                    $skills = $request->skills;
                }
            }

            $profile = $user->staffProfile ?? new StaffProfile;
            $profile->user_id = $user->id;
            $profile->skills = $skills; // Now it's a proper array
            $profile->hire_date = $request->hire_date;
            $profile->updated_by = $user->id;
            $profile->save();

            // Handle translations
            $profile->setTranslation('job_title', $request->job_title_ar, 'ar');
            if ($request->filled('job_title_en')) {
                $profile->setTranslation('job_title', $request->job_title_en, 'en');
            }

            $profile->setTranslation('bio', $request->bio_ar, 'ar');
            if ($request->filled('bio_en')) {
                $profile->setTranslation('bio', $request->bio_en, 'en');
            }

            return response()->json([
                'success' => true,
                'message' => __('dashboard.profile.staff_profile_updated_success'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.profile.staff_profile_update_failed', ['error' => $e->getMessage()]),
            ], 500);
        }
    }
}
