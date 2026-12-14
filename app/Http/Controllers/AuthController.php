<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create($data);

        return response()->json([
            'user' => $this->userPayload($user),
            'token' => $user->createToken('mobile')->plainTextToken,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are incorrect.']]);
        }

        return [
            'user' => $this->userPayload($user),
            'token' => $user->createToken('mobile')->plainTextToken,
        ];
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    /** Profile screen: name, email, phone, delivery address, favourites summary. */
    public function me(Request $request)
    {
        return $this->userPayload($request->user());
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'sometimes|string|max:100',
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'password' => 'sometimes|string|min:8|confirmed',
        ]);

        $user->update($data);

        return $this->userPayload($user->fresh());
    }

    /** Upload / replace the profile picture (multipart field `avatar`). */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $user = $request->user();
        $this->deleteAvatarFile($user);

        $user->avatar = basename($request->file('avatar')->store('avatars', 'local'));
        $user->save();

        return $this->userPayload($user);
    }

    public function deleteAvatar(Request $request)
    {
        $user = $request->user();
        $this->deleteAvatarFile($user);
        $user->avatar = null;
        $user->save();

        return $this->userPayload($user);
    }

    public function avatar(string $file)
    {
        $path = 'avatars/'.basename($file);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function deleteAvatarFile(User $user): void
    {
        if ($user->avatar) {
            Storage::disk('local')->delete('avatars/'.$user->avatar);
        }
    }

    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'avatar_url' => $user->avatar ? url('/api/avatars/'.$user->avatar) : null,
            'is_admin' => $user->is_admin,
            'favorites' => $user->favorites()->pluck('menu_items.name'),
            'orders_count' => $user->orders()->count(),
        ];
    }
}
