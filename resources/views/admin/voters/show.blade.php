@extends('layouts.app')

@section('title', 'Chi tiết cử tri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chi tiết cử tri</h1>
    <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                @if ($voter->avatar)
                    <img src="{{ asset('storage/' . $voter->avatar) }}" alt="Avatar" class="img-fluid rounded">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 220px;">
                        <span class="text-muted">Không có ảnh</span>
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 180px;">Mã cử tri</th>
                        <td>{{ $voter->voter_code }}</td>
                    </tr>
                    <tr>
                        <th>Họ tên</th>
                        <td>{{ $voter->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $voter->email }}</td>
                    </tr>
                    <tr>
                        <th>Số điện thoại</th>
                        <td>{{ $voter->phone }}</td>
                    </tr>
                    <tr>
                        <th>Ngày sinh</th>
                        <td>{{ optional($voter->birthday)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Địa chỉ</th>
                        <td>{{ $voter->address }}</td>
                    </tr>
                    <tr>
                        <th>Trạng thái</th>
                        <td>
                            <span class="badge bg-{{ $voter->status === 'active' ? 'success' : 'secondary' }}">
                                {{ $voter->status === 'active' ? 'Hoạt động' : 'Không hoạt động' }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Lịch sử bỏ phiếu</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Cuộc bầu cử</th>
                        <th>Ứng viên</th>
                        <th>Thời gian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($voter->votes as $vote)
                        <tr>
                            <td>{{ $vote->election?->title }}</td>
                            <td>{{ $vote->candidate?->full_name }}</td>
                            <td>{{ $vote->voted_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Chưa có lịch sử bỏ phiếu</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection