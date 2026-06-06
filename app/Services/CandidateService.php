<?php

namespace App\Services;

use App\Models\Candidate;

class CandidateService
{
    /**
     * Tạo ứng viên mới.
     */
    public function create(array $data): Candidate
    {
        $candidate = Candidate::create([
            'candidate_code' => $data['candidate_code'],
            'full_name' => $data['full_name'],
            'avatar' => $data['avatar'] ?? null,
            'party_name' => $data['party_name'] ?? null,
            'description' => $data['description'] ?? null,
            'manifesto' => $data['manifesto'] ?? null,
        ]);

        ActivityLogService::logCreated('candidates', $candidate->full_name, $data);

        return $candidate;
    }

    /**
     * Cập nhật ứng viên.
     */
    public function update(Candidate $candidate, array $data): Candidate
    {
        $candidate->update($data);

        ActivityLogService::logUpdated('candidates', $candidate->full_name, $data);

        return $candidate;
    }

    /**
     * Xóa ứng viên.
     */
    public function delete(Candidate $candidate): bool
    {
        ActivityLogService::logDeleted('candidates', $candidate->full_name);

        return $candidate->delete();
    }

    /**
     * Tìm kiếm ứng viên.
     */
    public function search(string $query)
    {
        return Candidate::where('candidate_code', 'like', "%$query%")
            ->orWhere('full_name', 'like', "%$query%")
            ->orWhere('party_name', 'like', "%$query%")
            ->paginate(15);
    }

    /**
     * Lấy ứng viên theo candidate_code.
     */
    public function getByCode(string $candidateCode): ?Candidate
    {
        return Candidate::where('candidate_code', $candidateCode)->first();
    }

    /**
     * Lấy toàn bộ ứng viên.
     */
    public function getAll()
    {
        return Candidate::orderBy('full_name')->paginate(15);
    }

    /**
     * Đếm ứng viên.
     */
    public function count(): int
    {
        return Candidate::count();
    }
}