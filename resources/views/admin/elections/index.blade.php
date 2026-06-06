@extends('layouts.app')

@section('title', 'Quản lý cuộc bầu cử')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Quản lý cuộc bầu cử</h1>
    <a href="{{ route('admin.elections.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Thêm cuộc bầu cử
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.elections.index') }}" class="row g-3 mb-4">
            <div class="col-md-8">
                <select name="status" class="form-select">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-md-4 d-grid">
                <button type="submit" class="btn btn-outline-primary">Lọc</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Thời gian</th>
                        <th>Trạng thái</th>
                        <th>Người tạo</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($elections as $election)
                        <tr>
                            <td>{{ $election->title }}</td>
                            <td>{{ optional($election->start_date)->format('d/m/Y') }} - {{ optional($election->end_date)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $election->status === 'open' ? 'success' : ($election->status === 'closed' ? 'secondary' : 'warning') }}">
                                    {{ strtoupper($election->status) }}
                                </span>
                            </td>
                            <td>{{ $election->creator?->name }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-sm btn-info text-white">Xem</a>
                                <a href="{{ route('admin.elections.edit', $election) }}" class="btn btn-sm btn-warning">Sửa</a>

                                @if($election->status !== 'open')
                                    <form action="{{ route('admin.elections.open', $election) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success" type="submit">Mở</button>
                                    </form>
                                @endif

                                @if($election->status !== 'closed')
                                    <form action="{{ route('admin.elections.close', $election) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-secondary" type="submit">Đóng</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.elections.destroy', $election) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Chưa có dữ liệu cuộc bầu cử</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $elections->links() }}
        </div>
    </div>
</div>
@endsection