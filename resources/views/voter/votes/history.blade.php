@extends('layouts.app')

@section('title', 'Lịch sử bỏ phiếu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Lịch sử bỏ phiếu của tôi</h1>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        @forelse($voteHistory as $vote)
            <div class="card mb-3 border-left-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="mb-1">{{ $vote->election->title }}</h5>
                            <p class="mb-2">
                                <span class="badge bg-secondary">{{ optional($vote->election->start_date)->format('d/m/Y') }} - {{ optional($vote->election->end_date)->format('d/m/Y') }}</span>
                                <span class="badge bg-{{ $vote->election->status === 'open' ? 'success' : 'secondary' }}">{{ strtoupper($vote->election->status) }}</span>
                            </p>
                            <p class="mb-0"><strong>Bỏ phiếu cho:</strong> {{ $vote->candidate->full_name }}</p>
                        </div>
                        <span class="badge bg-success">Đã bỏ phiếu</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">Bạn chưa bỏ phiếu trong bất kỳ cuộc bầu cử nào.</div>
        @endforelse
    </div>
</div>
@endsection