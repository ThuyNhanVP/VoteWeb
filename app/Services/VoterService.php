<?php

namespace App\Services;

use App\Models\Voter;
use App\Models\User;

class VoterService
{
    /**
     * Tạo cử tri mới.
     */
    public function create(array $data): Voter
    {
        $voter = Voter::create([
            'user_id' => $data['user_id'],
            'voter_code' => $data['voter_code'],
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'birthday' => $data['birthday'] ?? null,
            'address' => $data['address'] ?? null,
            'avatar' => $data['avatar'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);

        ActivityLogService::logCreated('voters', $voter->full_name, $data);

        return $voter;
    }

    /**
     * Cập nhật cử tri.
     */
    public function update(Voter $voter, array $data): Voter
    {
        $voter->update($data);

        ActivityLogService::logUpdated('voters', $voter->full_name, $data);

        return $voter;
    }

    /**
     * Xóa cử tri.
     */
    public function delete(Voter $voter): bool
    {
        ActivityLogService::logDeleted('voters', $voter->full_name);

        return $voter->delete();
    }

    /**
     * Tìm kiếm cử tri.
     */
    public function search(string $query)
    {
        return Voter::where('voter_code', 'like', "%$query%")
            ->orWhere('full_name', 'like', "%$query%")
            ->orWhere('email', 'like', "%$query%")
            ->orWhere('phone', 'like', "%$query%")
            ->paginate(15);
    }

    /**
     * Lấy cử tri theo voter_code.
     */
    public function getByCode(string $voterCode): ?Voter
    {
        return Voter::where('voter_code', $voterCode)->first();
    }

    /**
     * Lấy cử tri theo user_id.
     */
    public function getByUser(User $user): ?Voter
    {
        return Voter::where('user_id', $user->id)->first();
    }

    /**
     * Kích hoạt cử tri.
     */
    public function activate(Voter $voter): Voter
    {
        $voter->update(['status' => 'active']);

        ActivityLogService::log(
            action: 'activated',
            module: 'voters',
            description: "Kích hoạt cử tri: {$voter->full_name}"
        );

        return $voter;
    }

    /**
     * Vô hiệu hóa cử tri.
     */
    public function deactivate(Voter $voter): Voter
    {
        $voter->update(['status' => 'inactive']);

        ActivityLogService::log(
            action: 'deactivated',
            module: 'voters',
            description: "Vô hiệu hóa cử tri: {$voter->full_name}"
        );

        return $voter;
    }

    /**
     * Đếm cử tri.
     */
    public function count(): int
    {
        return Voter::count();
    }

    /**
     * Đếm cử tri hoạt động.
     */
    public function countActive(): int
    {
        return Voter::where('status', 'active')->count();
    }
}