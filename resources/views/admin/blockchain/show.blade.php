@extends('layouts.app')

@section('title', 'Chi tiết Block')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chi tiết Block #{{ $block->index }}</h1>
    <div>
        <a href="{{ route('admin.blockchain.index') }}" class="btn btn-secondary">Quay lại</a>
        <form action="{{ route('admin.blockchain.verify-block', $block) }}" method="POST" class="d-inline ms-2">
            @csrf
            <button type="submit" class="btn btn-success">Verify Block</button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <strong>Thông tin Block</strong>
                <span class="float-end badge bg-{{ $isValid ? 'success' : 'danger' }}">
                    {{ $isValid ? 'Hợp lệ' : 'Không hợp lệ' }}
                </span>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 180px;">Index</th>
                        <td>{{ $block->index }}</td>
                    </tr>
                    <tr>
                        <th>Timestamp</th>
                        <td>{{ $block->timestamp }}</td>
                    </tr>
                    <tr>
                        <th>Cuộc bầu cử</th>
                        <td>{{ $block->election?->title }}</td>
                    </tr>
                    <tr>
                        <th>Ứng viên</th>
                        <td>{{ $block->candidate?->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Voter Hash</th>
                        <td><code>{{ $block->voter_hash }}</code></td>
                    </tr>
                    <tr>
                        <th>Nonce</th>
                        <td>{{ $block->nonce }}</td>
                    </tr>
                    <tr>
                        <th>Difficulty</th>
                        <td><code>{{ $block->difficulty }}</code></td>
                    </tr>
                    <tr>
                        <th>Mining Time</th>
                        <td>{{ $block->mining_time }}s</td>
                    </tr>
                    <tr>
                        <th>Previous Hash</th>
                        <td><code>{{ $block->previous_hash }}</code></td>
                    </tr>
                    <tr>
                        <th>Current Hash</th>
                        <td><code>{{ $block->hash }}</code></td>
                    </tr>
                </table>
            </div>
        </div>

        @if($previousBlock)
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white">
                    <strong>Block Trước</strong>
                </div>
                <div class="card-body">
                    <p><strong>Index:</strong> {{ $previousBlock->index }}</p>
                    <p><strong>Hash:</strong> <code>{{ $previousBlock->hash }}</code></p>
                </div>
            </div>
        @endif

        @if($nextBlock)
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <strong>Block Sau</strong>
                </div>
                <div class="card-body">
                    <p><strong>Index:</strong> {{ $nextBlock->index }}</p>
                    <p><strong>Hash:</strong> <code>{{ $nextBlock->hash }}</code></p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <strong>Định dạng JSON</strong>
            </div>
            <div class="card-body">
                <pre class="bg-light p-2 rounded small overflow-auto">{{ json_encode($block->toArray(), JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
    </div>
</div>
@endsection