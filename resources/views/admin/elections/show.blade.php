@extends('layouts.app')

@section('title', 'Chi tiết cuộc bầu cử')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chi tiết cuộc bầu cử</h1>
    <a href="{{ route('admin.elections.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <strong>Thông tin cuộc bầu cử</strong>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 200px;">Tiêu đề</th>
                        <td>{{ $election->title }}</td>
                    </tr>
                    <tr>
                        <th>Mô tả</th>
                        <td>{{ $election->description }}</td>
                    </tr>
                    <tr>
                        <th>Trạng thái</th>
                        <td>
                            <span class="badge bg-{{ $election->status === 'open' ? 'success' : ($election->status === 'closed' ? 'secondary' : 'warning') }}">
                                {{ strtoupper($election->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Ngày bắt đầu</th>
                        <td>{{ optional($election->start_date)->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Ngày kết thúc</th>
                        <td>{{ optional($election->end_date)->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Người tạo</th>
                        <td>{{ $election->creator?->name }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Ứng viên</strong>
                <div class="d-flex gap-2">
                    @if($election->status !== 'open')
                        <form action="{{ route('admin.elections.open', $election) }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Mở cuộc bầu cử</button>
                        </form>
                    @endif
                    @if($election->status !== 'closed')
                        <form action="{{ route('admin.elections.close', $election) }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-secondary">Đóng cuộc bầu cử</button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if ($availableCandidates->isNotEmpty())
                    <form action="{{ route('admin.elections.add-candidate', $election) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label">Thêm ứng viên vào cuộc bầu cử</label>
                                <select name="candidate_id" class="form-select" required>
                                    <option value="">-- Chọn ứng viên --</option>
                                    @foreach($availableCandidates as $candidate)
                                        <option value="{{ $candidate->id }}">
                                            {{ $candidate->full_name }} ({{ $candidate->candidate_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">Thêm ứng viên</button>
                            </div>
                        </div>
                    </form>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Mã ứng viên</th>
                                <th>Họ tên</th>
                                <th>Đảng phái</th>
                                <th>Phiếu</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($election->candidates as $candidate)
                                <tr>
                                    <td>{{ $candidate->candidate_code }}</td>
                                    <td>{{ $candidate->full_name }}</td>
                                    <td>{{ $candidate->party_name }}</td>
                                    <td class="text-center">{{ $candidate->votes->where('election_id', $election->id)->count() }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.elections.remove-candidate', [$election, $candidate]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa ứng viên khỏi cuộc bầu cử?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Chưa có ứng viên</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Tổng hợp</strong>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Tổng cử tri:</strong> {{ \App\Models\Voter::count() }}</p>
                <p class="mb-2"><strong>Đã bỏ phiếu:</strong> {{ $election->votes->count() }}</p>
                <p class="mb-2"><strong>Chưa bỏ phiếu:</strong> {{ \App\Models\Voter::count() - $election->votes->count() }}</p>
                <p class="mb-0">
                    <strong>Tỷ lệ tham gia:</strong>
                    <span class="badge bg-primary">{{ $election->votes->count() > 0 ? round(($election->votes->count() / \App\Models\Voter::count()) * 100, 2) : 0 }}%</span>
                </p>
            </div>
        </div>

        @if($election->status === 'closed')
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <strong>Kết quả</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Họ tên</th>
                                    <th class="text-center">Phiếu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($results as $result)
                                    <tr>
                                        <td>{{ $result['candidate_name'] }}</td>
                                        <td class="text-center">{{ $result['votes'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection