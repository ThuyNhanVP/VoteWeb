@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted">Tổng cử tri</div>
                <div class="h2 mb-0">{{ $statistics['total_voters'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted">Tổng ứng viên</div>
                <div class="h2 mb-0">{{ $statistics['total_candidates'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted">Tổng cuộc bầu cử</div>
                <div class="h2 mb-0">{{ $statistics['total_elections'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted">Tổng phiếu</div>
                <div class="h2 mb-0">{{ $statistics['total_votes'] ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <strong>Thống kê tổng phiếu theo ngày</strong>
            </div>
            <div class="card-body">
                <canvas id="dailyVotesChart" height="120"></canvas>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Top ứng viên</strong>
            </div>
            <div class="card-body">
                <canvas id="topCandidatesChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <strong>Danh sách top ứng viên</strong>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($topCandidates as $candidate)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $candidate['name'] }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $candidate['votes'] }}</span>
                        </li>
                    @empty
                        <li class="list-group-item">Chưa có dữ liệu</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Thông tin nhanh</strong>
            </div>
            <div class="card-body">
                <p class="mb-2">Cử tri hoạt động: <strong>{{ $statistics['active_voters'] ?? 0 }}</strong></p>
                <p class="mb-2">Cuộc bầu cử đang mở: <strong>{{ $statistics['open_elections'] ?? 0 }}</strong></p>
                <p class="mb-0">Tỷ lệ tham gia sẽ được hiển thị ở các báo cáo chi tiết.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dailyVotesCtx = document.getElementById('dailyVotesChart');
    const topCandidatesCtx = document.getElementById('topCandidatesChart');

    const dailyVotesLabels = @json(array_column($dailyVotes, 'date'));
    const dailyVotesData = @json(array_column($dailyVotes, 'votes'));

    const topCandidatesLabels = @json(array_column($topCandidates, 'name'));
    const topCandidatesData = @json(array_column($topCandidates, 'votes'));

    if (dailyVotesCtx) {
        new Chart(dailyVotesCtx, {
            type: 'line',
            data: {
                labels: dailyVotesLabels,
                datasets: [{
                    label: 'Tổng phiếu theo ngày',
                    data: dailyVotesData,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    }

    if (topCandidatesCtx) {
        new Chart(topCandidatesCtx, {
            type: 'bar',
            data: {
                labels: topCandidatesLabels,
                datasets: [{
                    label: 'Số phiếu',
                    data: topCandidatesData,
                    backgroundColor: '#198754'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    }
});
</script>
@endpush