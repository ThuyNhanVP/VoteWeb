<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    /**
     * Ghi log hoạt động.
     */
    public static function log(
        string $action,
        string $module,
        ?string $description = null,
        ?array $payload = null,
        ?User $user = null
    ): ActivityLog {
        if ($user === null) {
            $user = auth()->user();
        }

        return ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'payload' => $payload,
        ]);
    }

    /**
     * Ghi log tạo bản ghi.
     */
    public static function logCreated(string $module, string $modelName, ?array $data = null): ActivityLog
    {
        return self::log(
            action: 'created',
            module: $module,
            description: "Tạo $modelName",
            payload: $data
        );
    }

    /**
     * Ghi log cập nhật bản ghi.
     */
    public static function logUpdated(string $module, string $modelName, ?array $data = null): ActivityLog
    {
        return self::log(
            action: 'updated',
            module: $module,
            description: "Cập nhật $modelName",
            payload: $data
        );
    }

    /**
     * Ghi log xóa bản ghi.
     */
    public static function logDeleted(string $module, string $modelName, ?array $data = null): ActivityLog
    {
        return self::log(
            action: 'deleted',
            module: $module,
            description: "Xóa $modelName",
            payload: $data
        );
    }

    /**
     * Ghi log đăng nhập.
     */
    public static function logLogin(User $user): ActivityLog
    {
        return self::log(
            action: 'login',
            module: 'authentication',
            description: "Đăng nhập",
            user: $user
        );
    }

    /**
     * Ghi log đăng xuất.
     */
    public static function logLogout(User $user): ActivityLog
    {
        return self::log(
            action: 'logout',
            module: 'authentication',
            description: "Đăng xuất",
            user: $user
        );
    }

    /**
     * Ghi log bỏ phiếu.
     */
    public static function logVote(User $user, int $electionId, int $candidateId): ActivityLog
    {
        return self::log(
            action: 'vote',
            module: 'voting',
            description: "Bỏ phiếu",
            payload: [
                'election_id' => $electionId,
                'candidate_id' => $candidateId,
            ],
            user: $user
        );
    }
}