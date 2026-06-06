@extends('layouts.app')

@section('title', 'Sửa ứng viên')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Sửa ứng viên</h1>
    <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">Quay lại</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.candidates.update', $candidate) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Mã ứng viên</label>
                    <input type="text" name="candidate_code" class="form-control @error('candidate_code') is-invalid @enderror" value="{{ old('candidate_code', $candidate->candidate_code) }}">
                    @error('candidate_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Họ tên</label>
                    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $candidate->full_name) }}">
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Đảng phái</label>
                    <input type="text" name="party_name" class="form-control @error('party_name') is-invalid @enderror" value="{{ old('party_name', $candidate->party_name) }}">
                    @error('party_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ảnh đại diện</label>
                    <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror">
                    @error('avatar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($candidate->avatar)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $candidate->avatar) }}" alt="Avatar" class="img-thumbnail" style="max-width: 120px;">
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label">Mô tả</label>
                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $candidate->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Chương trình hành động</label>
                    <textarea name="manifesto" rows="5" class="form-control @error('manifesto') is-invalid @enderror">{{ old('manifesto', $candidate->manifesto) }}</textarea>
                    @error('manifesto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Cập nhật ứng viên</button>
            </div>
        </form>
    </div>
</div>
@endsection