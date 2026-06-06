@extends('layouts.app')

@section('title', 'Biên nhận bỏ phiếu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Biên nhận bỏ phiếu</h1>
    <a href="{{ route('voter.votes.history') }}" class="btn btn-secondary">Quay lại lịch sử</a>
</div>

<div class="row g-4">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white text-center">
                <h4><i class="bi bi-check-circle-fill me-2"></i>Bỏ phiếu thành công</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="alert alert-info">
                        <p class="mb-1"><strong>Cuộc bầu cử:</strong> {{ $vote->election->title }}</p>
                        <p class="mb-0"><strong>Bỏ phiếu cho:</strong> {{ $vote->candidate->full_name }}</p>
                    </div>
                    <p class="mb-0 text-muted">Mã giao dịch: <code>{{ $vote->vote_hash }}</code></p>
                </div>

                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <p class="mb-2"><strong>Thông tin:</strong></p>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-coin me-2"></i>Mã phiếu: <code>{{ $vote->vote_hash }}</code></li>
                            <li><i class="bi bi-calendar me-2"></i>Thời gian: {{ $vote->voted_at?->format('d/m/Y H:i:s') }}</li>
                            <li><i class="bi bi-link me-2"></i>Blockchain block sẽ được tạo sau khi mining</li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <a href="{{ route('voter.votes.history') }}" class="btn btn-primary">Xem lịch sử bỏ phiếu</a>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Về trang chủ</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection