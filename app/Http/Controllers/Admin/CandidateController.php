<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Services\CandidateService;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    private CandidateService $candidateService;

    public function __construct(CandidateService $candidateService)
    {
        $this->candidateService = $candidateService;
    }

    /**
     * Hiển thị danh sách ứng viên.
     */
    public function index(Request $request)
    {
        if ($request->has('search')) {
            $candidates = $this->candidateService->search($request->search);
        } else {
            $candidates = Candidate::paginate(15);
        }

        return view('admin.candidates.index', compact('candidates'));
    }

    /**
     * Hiển thị form tạo ứng viên.
     */
    public function create()
    {
        return view('admin.candidates.create');
    }

    /**
     * Lưu ứng viên mới.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'candidate_code' => 'required|string|unique:candidates,candidate_code',
            'full_name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
            'party_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'manifesto' => 'nullable|string',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('candidates', 'public');
        }

        $this->candidateService->create($validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Tạo ứng viên thành công');
    }

    /**
     * Hiển thị chi tiết ứng viên.
     */
    public function show(Candidate $candidate)
    {
        $candidate->load('elections', 'votes');

        return view('admin.candidates.show', compact('candidate'));
    }

    /**
     * Hiển thị form chỉnh sửa.
     */
    public function edit(Candidate $candidate)
    {
        return view('admin.candidates.edit', compact('candidate'));
    }

    /**
     * Cập nhật ứng viên.
     */
    public function update(Request $request, Candidate $candidate)
    {
        $validated = $request->validate([
            'candidate_code' => 'required|string|unique:candidates,candidate_code,' . $candidate->id,
            'full_name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
            'party_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'manifesto' => 'nullable|string',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('candidates', 'public');
        }

        $this->candidateService->update($candidate, $validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Cập nhật ứng viên thành công');
    }

    /**
     * Xóa ứng viên.
     */
    public function destroy(Candidate $candidate)
    {
        $this->candidateService->delete($candidate);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Xóa ứng viên thành công');
    }
}