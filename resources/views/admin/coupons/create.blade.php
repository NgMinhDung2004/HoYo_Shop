@extends('layouts.admin')

@section('title', 'Tạo mã giảm giá')

@section('content')
<div class="page-header">
    <h2>Tạo mã giảm giá</h2>
    <a class="btn btn-outline-secondary" href="{{ route('admin.coupons.index') }}">Quay lại</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.coupons.store') }}" method="POST">
            @csrf
            @include('admin.coupons._form', ['coupon' => new \App\Models\Coupon()])
            <button class="btn btn-success" type="submit">Tạo</button>
        </form>
    </div>
</div>
@endsection

