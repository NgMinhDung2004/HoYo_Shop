@extends('layouts.admin')

@section('title', 'Mã giảm giá')

@section('content')
<div class="page-header">
    <h2>Mã giảm giá</h2>
    <div class="d-flex align-items-center">
        <form method="GET" class="form-inline mr-2">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm mr-2" placeholder="Tìm theo mã/tên...">
            <button class="btn btn-outline-secondary btn-sm" type="submit">Tìm</button>
        </form>
        <a class="btn btn-success" href="{{ route('admin.coupons.create') }}">Tạo mã</a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Mã</th>
                        <th style="width: 120px;" class="text-center">Loại</th>
                        <th style="width: 140px;" class="text-right">Giá trị</th>
                        <th style="width: 140px;" class="text-center">Đã dùng</th>
                        <th style="width: 170px;" class="text-center">Hiệu lực</th>
                        <th style="width: 120px;" class="text-center">Trạng thái</th>
                        <th style="width: 1%; white-space: nowrap;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $c)
                        <tr>
                            <td class="align-middle">
                                <div class="font-weight-600">{{ $c->code }}</div>
                                @if($c->name)<small class="text-muted">{{ $c->name }}</small>@endif
                            </td>
                            <td class="text-center align-middle">
                                <span class="badge badge-light">{{ $c->type === 'percent' ? '%' : 'Fixed' }}</span>
                            </td>
                            <td class="text-right align-middle">
                                @if($c->type === 'percent')
                                    <strong>{{ rtrim(rtrim(number_format((float)$c->value, 2, '.', ''), '0'), '.') }}%</strong>
                                @else
                                    <strong>{{ number_format((float)$c->value, 0, ',', '.') }}₫</strong>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                {{ $c->used_count }}
                                @if($c->usage_limit)
                                    <small class="text-muted">/ {{ $c->usage_limit }}</small>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <small class="text-muted">
                                    {{ $c->starts_at ? $c->starts_at->format('d/m/Y') : '—' }}
                                    →
                                    {{ $c->ends_at ? $c->ends_at->format('d/m/Y') : '—' }}
                                </small>
                            </td>
                            <td class="text-center align-middle">
                                @if($c->is_active)
                                    <span class="badge badge-success">Bật</span>
                                @else
                                    <span class="badge badge-secondary">Tắt</span>
                                @endif
                            </td>
                            <td class="text-center align-middle text-nowrap">
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.coupons.edit', $c->id) }}">Sửa</a>
                                <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa mã giảm giá này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có mã giảm giá nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($coupons->hasPages())
        <div class="card-footer">
            {{ $coupons->links() }}
        </div>
    @endif
</div>
@endsection

