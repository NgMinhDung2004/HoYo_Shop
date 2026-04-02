@extends('layouts.admin')

@section('title', 'Người dùng')

@section('content')
<div class="page-header">
    <h2>Người dùng</h2>
    <form method="GET" class="form-inline">
        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm mr-2" placeholder="Tìm theo tên/email...">
        <button class="btn btn-outline-secondary btn-sm" type="submit">Tìm</button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 80px;" class="text-center">ID</th>
                        <th>Người dùng</th>
                        <th style="width: 140px;" class="text-center">Quyền</th>
                        <th style="width: 140px;" class="text-center">Trạng thái</th>
                        <th style="width: 160px;" class="text-center">Xác thực email</th>
                        <th style="width: 1%; white-space: nowrap;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td class="text-center align-middle">{{ $u->id }}</td>
                            <td class="align-middle">
                                <div class="font-weight-600">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->email }}</small>
                            </td>
                            <td class="text-center align-middle">
                                @if($u->is_admin)
                                    <span class="badge badge-primary">Admin</span>
                                @else
                                    <span class="badge badge-light">User</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if($u->is_blocked)
                                    <span class="badge badge-danger">Bị khóa</span>
                                @else
                                    <span class="badge badge-success">Hoạt động</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if($u->email_verified_at)
                                    <span class="badge badge-success">Đã xác thực</span>
                                @else
                                    <span class="badge badge-secondary">Chưa</span>
                                @endif
                            </td>
                            <td class="text-center align-middle text-nowrap">
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.users.edit', $u->id) }}">Sửa</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Chưa có người dùng.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
        <div class="card-footer">{{ $users->links() }}</div>
    @endif
</div>
@endsection

