@extends('layouts.app')

@section('title', 'Chi tiết ứng viên')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chi tiết ứng viên</h1>
    <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                @if ($candidate->avatar)
                    <img src="{{ asset('storage/' . $candidate->avatar) }}" alt="Avatar" class="img-fluid rounded">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 220px;">
                        <span class="text-muted">Không có ảnh</span>
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 180px;">Mã ứng viên</th>
                        <td>{{ $candidate->candidate_code }}</td>
                    </tr>
                    <tr>
                        <th>Họ tên</th>
                        <td>{{ $candidate->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Đảng phái</th>
                        <td>{{ $candidate->party_name }}</td>
                    </tr>
                    <tr>
                        <th>Mô tả</th>
                        <td>{{ $candidate->description }}</td>
                    </tr>
                    <tr>
                        <th>Chương trình</th>
                        <td>{{ $candidate->manifesto }}</td>
                    </tr>
                    <tr>
                        <th>Tổng phiếu</th>
                        <td>{{ $candidate->votes->count() }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Cuộc bầu cử tham gia</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidate->elections as $election)
                        <tr>
                            <td>{{ $election->title }}</td>
                            <td>{{ $election->status }}</td>
                            <td>{{ optional($election->start_date)->format('d/m/Y') }} - {{ optional($election->end_date)->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Chưa tham gia cuộc bầu cử nào</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection