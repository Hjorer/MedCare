<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'gender' => ['nullable', 'in:male,female'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'avatar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $avatarPath = $user->avatar;

        if ((string) $request->input('remove_avatar') === '1') {
            if ($avatarPath) {
                $fullOldPath = storage_path('app/public/' . ltrim($avatarPath, '/'));
                if (File::exists($fullOldPath)) {
                    File::delete($fullOldPath);
                }
            }
            $avatarPath = null;
        }

        if ($request->hasFile('avatar')) {
            $dir = storage_path('app/public/avatars');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            if ($avatarPath) {
                $fullOldPath = storage_path('app/public/' . ltrim($avatarPath, '/'));
                if (File::exists($fullOldPath)) {
                    File::delete($fullOldPath);
                }
            }

            $file = $request->file('avatar');
            $filename = 'user_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $avatarPath = 'avatars/' . $filename;
        }

        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'gender' => $validated['gender'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'avatar' => $avatarPath,
        ])->save();

        $user->refresh();

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'gender' => $user->gender,
                    'gender_label' => $user->gender_label,
                    'birth_date' => $user->birth_date?->format('Y-m-d'),
                    'birth_date_formatted' => $user->birth_date?->format('d.m.Y'),
                    'age' => $user->age,
                    'avatar_url' => $user->avatar_url,
                ],
            ]);
        }

        return back()->with('status', 'Профиль обновлён.');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
