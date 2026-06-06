<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Candidate;
use App\Services\ElectionService;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    private ElectionService $electionService;

    public function __construct(ElectionService $electionService)
    {
        $this->electionService = $electionService;
    }

    public function index(Request $request)
    {
        $query = Election::with('creator');

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $elections = $query->paginate(15);

        return view('admin.elections.index', compact('elections'));
    }

    public function create()
    {
        return view('admin.elections.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:draft,open,closed',
        ]);

        $this->electionService->create($validated);

        return redirect()->route('admin.elections.index')
            ->with('success', 'Tạo cuộc bầu cử thành công');
    }

    public function show(Election $election)
    {
        $election->load('candidates', 'votes', 'creator');
        $results = $this->electionService->getResults($election);
        $availableCandidates = Candidate::whereNotIn('id', $election->candidates->pluck('id'))->get();

        return view('admin.elections.show', compact('election', 'results', 'availableCandidates'));
    }

    public function edit(Election $election)
    {
        $candidates = Candidate::all();

        return view('admin.elections.edit', compact('election', 'candidates'));
    }

    public function update(Request $request, Election $election)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:draft,open,closed',
        ]);

        $this->electionService->update($election, $validated);

        return redirect()->route('admin.elections.index')
            ->with('success', 'Cập nhật cuộc bầu cử thành công');
    }

    public function destroy(Election $election)
    {
        $this->electionService->delete($election);

        return redirect()->route('admin.elections.index')
            ->with('success', 'Xóa cuộc bầu cử thành công');
    }

    public function open(Election $election)
    {
        $this->electionService->open($election);

        return back()->with('success', 'Mở cuộc bầu cử thành công');
    }

    public function close(Election $election)
    {
        $this->electionService->close($election);

        return back()->with('success', 'Đóng cuộc bầu cử thành công');
    }

    public function addCandidate(Request $request, Election $election)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        $candidate = Candidate::findOrFail($request->candidate_id);
        $this->electionService->addCandidate($election, $candidate);

        return back()->with('success', 'Thêm ứng viên thành công');
    }

    public function removeCandidate(Election $election, Candidate $candidate)
    {
        $this->electionService->removeCandidate($election, $candidate);

        return back()->with('success', 'Xóa ứng viên thành công');
    }
}