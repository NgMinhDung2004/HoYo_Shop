@extends('layouts.admin')

@section('title', 'Sửa mã giảm giá')

@section('content')
<div class="page-header">
    <h2>Sửa mã giảm giá</h2>
    <a class="btn btn-outline-secondary" href="{{ route('admin.coupons.index') }}">Quay lại</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.coupons._form', ['coupon' => $coupon])
            <div class="d-flex align-items-center">
                <button class="btn btn-primary" type="submit">Lưu</button>
                <small class="text-muted ml-3">Đã dùng: <strong>{{ $coupon->used_count }}</strong></small>
            </div>
        </form>
    </div>
</div>
@endsection

