@extends('layouts.admin')

@section('title', 'Sửa người dùng')

@section('content')
<div class="page-header">
    <h2>Sửa người dùng</h2>
    <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Quay lại</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Tên</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <div class="form-check">
                        <input type="checkbox" name="is_admin" class="form-check-input" id="is_admin" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_admin">Là admin</label>
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <div class="form-check">
                        <input type="checkbox" name="is_blocked" class="form-check-input" id="is_blocked" {{ old('is_blocked', $user->is_blocked) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_blocked">Khóa tài khoản</label>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <button class="btn btn-primary" type="submit">Lưu</button>
                <small class="text-muted ml-3">ID: {{ $user->id }} • Tạo: {{ $user->created_at?->format('d/m/Y H:i') }}</small>
            </div>
        </form>
    </div>
</div>
@endsection

