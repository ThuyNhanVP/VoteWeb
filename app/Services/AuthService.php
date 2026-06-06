<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthService
{
    /**
     * Đăng ký người dùng mới.
     */
    public function register(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        ActivityLogService::logCreated('authentication', 'User', $data);

        return $user;
    }

    /**
     * Xác thực người dùng.
     */
    public function login(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        ActivityLogService::logLogin($user);

        return $user;
    }

    /**
     * Đăng xuất.
     */
    public function logout(User $user): void
    {
        ActivityLogService::logLogout($user);
    }

    /**
     * Gán role cho user.
     */
    public function assignRole(User $user, string $roleName): void
    {
        $role = \App\Models\Role::where('name', $roleName)->firstOrFail();
        $user->roles()->syncWithoutDetaching([$role->id]);
    }

    /**
     * Kiểm tra user có role không.
     */
    public function hasRole(User $user, string $roleName): bool
    {
        return $user->roles()->where('name', $roleName)->exists();
    }

    /**
     * Kiểm tra user có permission không.
     */
    public function hasPermission(User $user, string $permissionName): bool
    {
        $permissions = $user->roles()
            ->with('permissions')
            ->get()
            ->pluck('permissions')
            ->flatten();

        return $permissions->where('name', $permissionName)->isNotEmpty();
    }

    /**
     * Cập nhật mật khẩu.
     */
    public function updatePassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        ActivityLogService::log(
            action: 'password_changed',
            module: 'authentication',
            description: 'Thay đổi mật khẩu',
            user: $user
        );
    }
}