@extends('layouts.app')

@section('title', 'Bỏ phiếu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Danh sách cuộc bầu cử đang mở</h1>
</div>

<div class="row g-4">
    @forelse($openElections as $election)
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">{{ $election->title }}</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Thời gian:</strong> {{ optional($election->start_date)->format('d/m/Y') }} - {{ optional($election->end_date)->format('d/m/Y') }}</p>
                    <p class="mb-2"><strong>Trạng thái:</strong> <span class="badge bg-success">{{ strtoupper($election->status) }}</span></p>
                    <p class="mb-0">{{ $election->description }}</p>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('voter.elections.show', $election) }}" class="btn btn-primary w-100">Xem chi tiết & Bỏ phiếu</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Hiện chưa có cuộc bầu cử nào đang mở.</div>
        </div>
    @endforelse
</div>

<div class="mt-3">
    {{ $openElections->links() }}
</div>
@endsection