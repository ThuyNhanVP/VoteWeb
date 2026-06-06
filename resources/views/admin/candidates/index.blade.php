@extends('layouts.app')

@section('title', 'Quản lý ứng viên')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Quản lý ứng viên</h1>
    <a href="{{ route('admin.candidates.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Thêm ứng viên
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã ứng viên</th>
                        <th>Họ tên</th>
                        <th>Đảng phái</th>
                        <th class="text-end">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $candidate)
                        <tr>
                            <td>{{ $candidate->candidate_code }}</td>
                            <td>{{ $candidate->full_name }}</td>
                            <td>{{ $candidate->party_name }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.candidates.show', $candidate) }}" class="btn btn-sm btn-info text-white">Xem</a>
                                <a href="{{ route('admin.candidates.edit', $candidate) }}" class="btn btn-sm btn-warning">Sửa</a>

                                <form action="{{ route('admin.candidates.destroy', $candidate) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Chưa có dữ liệu ứng viên</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $candidates->links() }}
        </div>
    </div>
</div>
@endsection