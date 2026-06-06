<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Candidate::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('full_name', 'like', "%{$search}%")
                ->orWhere('candidate_code', 'like', "%{$search}%")
                ->orWhere('party_name', 'like', "%{$search}%");
        }

        $candidates = $query->orderBy('full_name')->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Danh sách ứng viên',
            'data' => $candidates,
        ]);
    }

    public function show(Candidate $candidate): JsonResponse
    {
        $candidate->load('elections', 'votes');

        return response()->json([
            'success' => true,
            'message' => 'Chi tiết ứng viên',
            'data' => $candidate,
        ]);
    }
}