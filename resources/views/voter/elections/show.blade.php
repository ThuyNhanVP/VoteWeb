@extends('layouts.app')

@section('title', 'Chi tiết cuộc bầu cử')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">{{ $election->title }}</h1>
    <a href="{{ route('voter.elections.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <p><strong>Thời gian:</strong> {{ optional($election->start_date)->format('d/m/Y H:i') }} - {{ optional($election->end_date)->format('d/m/Y H:i') }}</p>
                <p><strong>Trạng thái:</strong> <span class="badge bg-{{ $election->status === 'open' ? 'success' : 'warning' }}">{{ strtoupper($election->status) }}</span></p>
                <hr>
                <p>{{ $election->description }}</p>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Danh sách ứng viên</strong>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('voter.elections.vote', $election) }}">
                    @csrf

                    @forelse ($election->candidates as $candidate)
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="candidate_id" id="candidate_{{ $candidate->id }}" value="{{ $candidate->id }}" {{ $loop->first && !request()->candidate_id ? 'checked' : '' }}>
                            <label class="form-check-label" for="candidate_{{ $candidate->id }}">
                                <h5>{{ $candidate->full_name }}</h5>
                                @if($candidate->party_name)
                                    <small class="text-muted">{{ $candidate->party_name }}</small><br>
                                @endif
                                <p class="mb-1">{{ $candidate->description }}</p>
                                @if($candidate->manifesto)
                                    <details>
                                        <summary class="text-primary">Xem chương trình hành động</summary>
                                        <p class="mt-2 small">{{ $candidate->manifesto }}</p>
                                    </details>
                                @endif
                            </label>
                        </div>
                    @empty
                        <p class="text-center text-muted">Hiện chưa có ứng viên cho cuộc bầu cử này.</p>
                    @endforelse

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100" {{ $hasVoted ? 'disabled' : '' }}>
                            {{ $hasVoted ? 'Bạn đã bỏ phiếu trong cuộc bầu cử này' : 'Bỏ phiếu' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <strong>Thông tin</strong>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Người tạo:</strong> {{ $election->creator?->name }}</p>
                <p class="mb-1">
                    <strong>Đã bỏ phiếu:</strong>
                    <span class="badge bg-primary">{{ $election->votes->count() }}</span>
                </p>
                <p class="mb-0">
                    <strong>Tỷ lệ tham gia:</strong>
                    <span class="badge bg-info">{{ $election->votes->count() > 0 ? round(($election->votes->count() / \App\Models\Voter::count()) * 100, 2) : 0 }}%</span>
                </p>
            </div>
        </div>

        @if($hasVoted)
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <strong>Đã bỏ phiếu</strong>
                </div>
                <div class="card-body">
                    <p class="mb-2">Bạn đã bỏ phiếu trong cuộc bầu cử này.</p>
                    <a href="{{ route('voter.votes.history') }}" class="btn btn-primary w-100">Xem lịch sử bỏ phiếu</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection