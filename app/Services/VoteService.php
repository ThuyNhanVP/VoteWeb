<?php

namespace App\Services;

use App\Models\Vote;
use App\Models\Election;
use App\Models\Voter;
use App\Models\Candidate;
use App\Services\Blockchain\BlockchainService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class VoteService
{
    private BlockchainService $blockchainService;

    public function __construct()
    {
        $this->blockchainService = new BlockchainService();
    }

    /**
     * Kiểm tra cử tri có thể bỏ phiếu không.
     */
    public function canVote(Voter $voter, Election $election): array
    {
        $errors = [];

        if ($election->status !== 'open') {
            $errors[] = 'Cuộc bầu cử không đang mở';
        }

        $electionService = new ElectionService();
        if (!$electionService->isOpen($election)) {
            $errors[] = 'Cuộc bầu cử đã kết thúc hoặc chưa bắt đầu';
        }

        $hasVoted = Vote::where('election_id', $election->id)
            ->where('voter_id', $voter->id)
            ->exists();

        if ($hasVoted) {
            $errors[] = 'Cử tri đã bỏ phiếu trong cuộc bầu cử này';
        }

        return [
            'can_vote' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Tạo phiếu bầu và blockchain block.
     */
    public function castVote(Voter $voter, Election $election, Candidate $candidate): Vote
    {
        $canVote = $this->canVote($voter, $election);

        if (!$canVote['can_vote']) {
            throw new \Exception(implode(', ', $canVote['errors']));
        }

        if (!$election->candidates->contains($candidate)) {
            throw new ModelNotFoundException('Ứng viên không thuộc cuộc bầu cử này');
        }

        $voteHash = hash('sha256', $voter->id . $election->id . time());

        $vote = Vote::create([
            'election_id' => $election->id,
            'candidate_id' => $candidate->id,
            'voter_id' => $voter->id,
            'user_id' => $voter->user_id,
            'vote_hash' => $voteHash,
            'voted_at' => now(),
        ]);

        try {
            $blockchainBlock = $this->blockchainService->createBlockForVote($vote);

            ActivityLogService::logVote($voter->user, $election->id, $candidate->id);

            return $vote;
        } catch (\Exception $e) {
            $vote->delete();
            throw $e;
        }
    }

    /**
     * Lấy lịch sử bỏ phiếu của cử tri.
     */
    public function getVoteHistory(Voter $voter): \Illuminate\Database\Eloquent\Collection
    {
        return Vote::where('voter_id', $voter->id)
            ->with(['election', 'candidate'])
            ->orderBy('voted_at', 'desc')
            ->get();
    }

    /**
     * Lấy lịch sử bỏ phiếu của user.
     */
    public function getUserVoteHistory($user): \Illuminate\Database\Eloquent\Collection
    {
        return Vote::where('user_id', $user->id)
            ->with(['election', 'candidate', 'voter'])
            ->orderBy('voted_at', 'desc')
            ->get();
    }

    /**
     * Kiểm tra cử tri đã bỏ phiếu trong cuộc bầu cử chưa.
     */
    public function hasVoted(Voter $voter, Election $election): bool
    {
        return Vote::where('election_id', $election->id)
            ->where('voter_id', $voter->id)
            ->exists();
    }

    /**
     * Lấy phiếu bầu theo vote_hash.
     */
    public function getByHash(string $hash): ?Vote
    {
        return Vote::where('vote_hash', $hash)->first();
    }
}