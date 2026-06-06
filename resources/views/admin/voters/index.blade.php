@extends('layouts.app')

@section('title', 'Quản lý cử tri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Quản lý cử tri</h1>
    <a href="{{ route('admin.voters.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Thêm cử tri
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.voters.index') }}" class="row g-3 mb-4">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo mã, tên, email, số điện thoại..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 d-grid">
                <button type="submit" class="btn btn-outline-primary">Tìm kiếm</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã cử tri</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($voters as $voter)
                        <tr>
                            <td>{{ $voter->voter_code }}</td>
                            <td>{{ $voter->full_name }}</td>
                            <td>{{ $voter->email }}</td>
                            <td>{{ $voter->phone }}</td>
                            <td>
                                <span class="badge bg-{{ $voter->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ $voter->status === 'active' ? 'Hoạt động' : 'Không hoạt động' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.voters.show', $voter) }}" class="btn btn-sm btn-info text-white">Xem</a>
                                <a href="{{ route('admin.voters.edit', $voter) }}" class="btn btn-sm btn-warning">Sửa</a>

                                <form action="{{ route('admin.voters.destroy', $voter) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Chưa có dữ liệu cử tri</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $voters->links() }}
        </div>
    </div>
</div>
@endsection