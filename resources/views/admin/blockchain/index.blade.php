@extends('layouts.app')

@section('title', 'Blockchain Explorer')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Blockchain Explorer</h1>
    <div>
        <form method="GET" action="{{ route('admin.blockchain.index') }}" class="d-inline me-2">
            <select name="election_id" class="form-select d-inline" style="width: auto;">
                <option value="">Tất cả cuộc bầu cử</option>
                @foreach(\App\Models\Election::orderBy('title')->get() as $election)
                    <option value="{{ $election->id }}" {{ request('election_id') == $election->id ? 'selected' : '' }}>{{ $election->title }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-primary">Lọc</button>
        </form>
        <form action="{{ route('admin.blockchain.verify') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Verify Chain</button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Blockchain Blocks</strong>
                <span class="float-end badge bg-{{ $isValid ? 'success' : 'danger' }}">
                    {{ $isValid ? 'Hợp lệ' : 'Không hợp lệ' }}
                </span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Index</th>
                                <th>Timestamp</th>
                                <th>Cuộc bầu cử</th>
                                <th>Ứng viên</th>
                                <th>Block Hash</th>
                                <th class="text-center">Verify</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($blocks as $block)
                                <tr>
                                    <td>{{ $block->index }}</td>
                                    <td>{{ $block->timestamp }}</td>
                                    <td>{{ $block->election?->title }}</td>
                                    <td>{{ $block->candidate?->full_name }}</td>
                                    <td><code class="small">{{ Str::limit($block->hash, 16) }}</code></td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.blockchain.verify-block', $block) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">Verify</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Chưa có block nào được tạo</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $blocks->links() }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <strong>Thống kê</strong>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Tổng số blocks:</strong> <span class="badge bg-primary">{{ $totalBlocks }}</span></p>
                <p class="mb-0"><strong>Tình trạng:</strong> <span class="badge bg-{{ $isValid ? 'success' : 'danger' }}">{{ $isValid ? 'Hợp lệ' : 'Không hợp lệ' }}</span></p>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Cách hoạt động</strong>
            </div>
            <div class="card-body small">
                <ul class="list-unstyled">
                    <li><strong>Proof of Work:</strong> Difficulty <code class="text-info">0000</code></li>
                    <li><strong>Hashing:</strong> SHA256</li>
                    <li><strong>Mining time:</strong> Tính tự động</li>
                    <li><strong>Verify:</strong> Kiểm tra hash và previous_hash</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection