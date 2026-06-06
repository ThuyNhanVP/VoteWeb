<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use App\Services\VoterService;
use Illuminate\Http\Request;

class VoterController extends Controller
{
    private VoterService $voterService;

    public function __construct(VoterService $voterService)
    {
        $this->voterService = $voterService;
    }

    /**
     * Hiển thị danh sách cử tri.
     */
    public function index(Request $request)
    {
        if ($request->has('search')) {
            $voters = $this->voterService->search($request->search);
        } else {
            $voters = Voter::with('user')->paginate(15);
        }

        return view('admin.voters.index', compact('voters'));
    }

    /**
     * Hiển thị form tạo cử tri.
     */
    public function create()
    {
        return view('admin.voters.create');
    }

    /**
     * Lưu cử tri mới.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:voters,user_id',
            'voter_code' => 'required|string|unique:voters,voter_code',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:voters,email',
            'phone' => 'nullable|string|max:20',
            'birthday' => 'nullable|date',
            'address' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $this->voterService->create($validated);

        return redirect()->route('admin.voters.index')
            ->with('success', 'Tạo cử tri thành công');
    }

    /**
     * Hiển thị chi tiết cử tri.
     */
    public function show(Voter $voter)
    {
        $voter->load('user', 'votes.election', 'votes.candidate');

        return view('admin.voters.show', compact('voter'));
    }

    /**
     * Hiển thị form chỉnh sửa.
     */
    public function edit(Voter $voter)
    {
        return view('admin.voters.edit', compact('voter'));
    }

    /**
     * Cập nhật cử tri.
     */
    public function update(Request $request, Voter $voter)
    {
        $validated = $request->validate([
            'voter_code' => 'required|string|unique:voters,voter_code,' . $voter->id,
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:voters,email,' . $voter->id,
            'phone' => 'nullable|string|max:20',
            'birthday' => 'nullable|date',
            'address' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $this->voterService->update($voter, $validated);

        return redirect()->route('admin.voters.index')
            ->with('success', 'Cập nhật cử tri thành công');
    }

    /**
     * Xóa cử tri.
     */
    public function destroy(Voter $voter)
    {
        $this->voterService->delete($voter);

        return redirect()->route('admin.voters.index')
            ->with('success', 'Xóa cử tri thành công');
    }

    /**
     * Kích hoạt cử tri.
     */
    public function activate(Voter $voter)
    {
        $this->voterService->activate($voter);

        return back()->with('success', 'Kích hoạt cử tri thành công');
    }

    /**
     * Vô hiệu hóa cử tri.
     */
    public function deactivate(Voter $voter)
    {
        $this->voterService->deactivate($voter);

        return back()->with('success', 'Vô hiệu hóa cử tri thành công');
    }
}