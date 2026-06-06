<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use App\Services\VoteService;
use App\Services\VoterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    private VoteService $voteService;
    private VoterService $voterService;

    public function __construct(VoteService $voteService, VoterService $voterService)
    {
        $this->voteService = $voteService;
        $this->voterService = $voterService;
    }

    public function castVote(Request $request, Election $election): JsonResponse
    {
        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        $user = Auth::user();
        $voter = $this->voterService->getByUser($user);

        if (!$voter) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không phải là cử tri',
            ], 403);
        }

        $candidate = Candidate::findOrFail($validated['candidate_id']);

        try {
            $vote = $this->voteService->castVote($voter, $election, $candidate);

            return response()->json([
                'success' => true,
                'message' => 'Bỏ phiếu thành công',
                'data' => $vote->load('election', 'candidate', 'voter', 'transaction'),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function history(Request $request): JsonResponse
    {
        $user = Auth::user();
        $voter = $this->voterService->getByUser($user);

        if (!$voter) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không phải là cử tri',
            ], 403);
        }

        $history = $this->voteService->getVoteHistory($voter);

        return response()->json([
            'success' => true,
            'message' => 'Lịch sử bỏ phiếu',
            'data' => $history,
        ]);
    }

    public function receipt(\App\Models\Vote $vote): JsonResponse
    {
        $vote->load('election', 'candidate', 'voter', 'transaction');

        return response()->json([
            'success' => true,
            'message' => 'Biên nhận bỏ phiếu',
            'data' => $vote,
        ]);
    }
}