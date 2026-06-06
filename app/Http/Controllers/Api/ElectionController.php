<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Services\ElectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    private ElectionService $electionService;

    public function __construct(ElectionService $electionService)
    {
        $this->electionService = $electionService;
    }

    public function index(Request $request): JsonResponse
    {
        $query = Election::with(['creator', 'candidates']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $elections = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Danh sách cuộc bầu cử',
            'data' => $elections,
        ]);
    }

    public function show(Election $election): JsonResponse
    {
        $election->load(['creator', 'candidates', 'votes']);

        return response()->json([
            'success' => true,
            'message' => 'Chi tiết cuộc bầu cử',
            'data' => $election,
        ]);
    }

    public function results(Election $election): JsonResponse
    {
        $election->load('candidates');
        $results = $this->electionService->getResults($election);

        return response()->json([
            'success' => true,
            'message' => 'Kết quả cuộc bầu cử',
            'data' => [
                'election' => $election,
                'results' => $results,
                'total_votes' => $this->electionService->getTotalVotes($election),
                'participation_rate' => $this->electionService->getParticipationRate($election),
            ],
        ]);
    }
}