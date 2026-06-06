<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use App\Services\VoteService;
use App\Services\VoterService;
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

    public function index()
    {
        $voter = $this->voterService->getByUser(Auth::user());

        if (!$voter) {
            abort(403, 'Bạn không phải là cử tri');
        }

        $openElections = Election::where('status', 'open')
            ->with('candidates')
            ->paginate(10);

        return view('voter.elections.index', compact('openElections', 'voter'));
    }

    public function show(Election $election)
    {
        $voter = $this->voterService->getByUser(Auth::user());

        if (!$voter) {
            abort(403, 'Bạn không phải là cử tri');
        }

        $hasVoted = $this->voteService->hasVoted($voter, $election);
        $canVote = $this->voteService->canVote($voter, $election);

        return view('voter.elections.show', compact('election', 'voter', 'hasVoted', 'canVote'));
    }

    public function castVote(Request $request, Election $election)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        $voter = $this->voterService->getByUser(Auth::user());
        $candidate = Candidate::findOrFail($request->candidate_id);

        if (!$voter) {
            return back()->with('error', 'Bạn không phải là cử tri');
        }

        try {
            $vote = $this->voteService->castVote($voter, $election, $candidate);

            return redirect()->route('voter.votes.receipt', $vote)
                ->with('success', 'Bỏ phiếu thành công!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function receipt(Vote $vote)
    {
        $vote->load('election', 'candidate', 'voter');

        return view('voter.votes.receipt', compact('vote'));
    }

    public function history()
    {
        $voter = $this->voterService->getByUser(Auth::user());

        if (!$voter) {
            abort(403, 'Bạn không phải là cử tri');
        }

        $voteHistory = $this->voteService->getVoteHistory($voter);

        return view('voter.votes.history', compact('voteHistory', 'voter'));
    }
}