<?php

namespace App\Services;

use App\Models\Election;
use App\Models\Candidate;
use Carbon\Carbon;

class ElectionService
{
    /**
     * Tạo cuộc bầu cử mới.
     */
    public function create(array $data): Election
    {
        $election = Election::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => $data['status'] ?? 'draft',
            'created_by' => auth()->id(),
        ]);

        ActivityLogService::logCreated('elections', $election->title, $data);

        return $election;
    }

    /**
     * Cập nhật cuộc bầu cử.
     */
    public function update(Election $election, array $data): Election
    {
        $election->update($data);

        ActivityLogService::logUpdated('elections', $election->title, $data);

        return $election;
    }

    /**
     * Xóa cuộc bầu cử.
     */
    public function delete(Election $election): bool
    {
        ActivityLogService::logDeleted('elections', $election->title);

        return $election->delete();
    }

    /**
     * Mở cuộc bầu cử.
     */
    public function open(Election $election): Election
    {
        $election->update(['status' => 'open']);

        ActivityLogService::log(
            action: 'opened',
            module: 'elections',
            description: "Mở cuộc bầu cử: {$election->title}"
        );

        return $election;
    }

    /**
     * Đóng cuộc bầu cử.
     */
    public function close(Election $election): Election
    {
        $election->update(['status' => 'closed']);

        ActivityLogService::log(
            action: 'closed',
            module: 'elections',
            description: "Đóng cuộc bầu cử: {$election->title}"
        );

        return $election;
    }

    /**
     * Kiểm tra cuộc bầu cử có đang mở không.
     */
    public function isOpen(Election $election): bool
    {
        if ($election->status !== 'open') {
            return false;
        }

        $now = Carbon::now();

        return $now->between(
            Carbon::parse($election->start_date),
            Carbon::parse($election->end_date)
        );
    }

    /**
     * Thêm ứng viên vào cuộc bầu cử.
     */
    public function addCandidate(Election $election, Candidate $candidate): void
    {
        $election->candidates()->attach($candidate->id);

        ActivityLogService::log(
            action: 'candidate_added',
            module: 'elections',
            description: "Thêm ứng viên {$candidate->full_name} vào cuộc bầu cử {$election->title}"
        );
    }

    /**
     * Xóa ứng viên khỏi cuộc bầu cử.
     */
    public function removeCandidate(Election $election, Candidate $candidate): void
    {
        $election->candidates()->detach($candidate->id);

        ActivityLogService::log(
            action: 'candidate_removed',
            module: 'elections',
            description: "Xóa ứng viên {$candidate->full_name} khỏi cuộc bầu cử {$election->title}"
        );
    }

    /**
     * Lấy kết quả bầu cử.
     */
    public function getResults(Election $election): array
    {
        $results = [];

        foreach ($election->candidates as $candidate) {
            $voteCount = $election->votes()
                ->where('candidate_id', $candidate->id)
                ->count();

            $results[] = [
                'candidate_id' => $candidate->id,
                'candidate_name' => $candidate->full_name,
                'votes' => $voteCount,
            ];
        }

        usort($results, function ($a, $b) {
            return $b['votes'] <=> $a['votes'];
        });

        return $results;
    }

    /**
     * Lấy tổng số phiếu bầu.
     */
    public function getTotalVotes(Election $election): int
    {
        return $election->votes()->count();
    }

    /**
     * Lấy tỷ lệ tham gia.
     */
    public function getParticipationRate(Election $election): float
    {
        $totalVoters = \App\Models\Voter::count();
        $totalVotes = $this->getTotalVotes($election);

        if ($totalVoters === 0) {
            return 0;
        }

        return ($totalVotes / $totalVoters) * 100;
    }
}