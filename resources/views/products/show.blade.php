@extends('layouts.user')

@section('title', $product->name . ' - HoYo Shop')

@section('content')
<div class="mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">&larr; Quay lại danh sách</a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        @if($product->image)
            <img src="/images/products/{{ basename($product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: contain;" onerror="this.style.display='none'; document.getElementById('noImage').style.display='block';">
            <div id="noImage" class="text-muted text-center py-5" style="display:none; background: #f5f5f5; border-radius: 8px;">
                <p>Không tải được ảnh</p>
            </div>
        @else
            <div class="text-muted text-center py-5" style="background: #f5f5f5; border-radius: 8px;">
                <p>Không có ảnh</p>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <h1 class="mb-3">{{ $product->name }}</h1>

        <div class="mb-3">
            <p class="text-muted mb-1">Danh mục:</p>
            <p><strong>{{ $product->category->name ?? '—' }}</strong></p>
        </div>

        <div class="mb-3">
            <p class="text-muted mb-1">Mô tả:</p>
            <p>{{ $product->description ?: 'Không có mô tả' }}</p>
        </div>

        <div class="mb-3">
            <p class="text-muted mb-1">Giá:</p>
            <h3 class="text-danger"><strong>{{ number_format($product->price, 0, ',', '.') }}₫</strong></h3>
        </div>

        <div class="mb-3">
            <p class="text-muted mb-1">Số lượng sẵn:</p>
            <p>
                @if($product->quantity > 0)
                    <span class="badge badge-success">{{ $product->quantity }} sản phẩm</span>
                @else
                    <span class="badge badge-danger">Hết hàng</span>
                @endif
            </p>
        </div>

        <div class="mb-3">
            <p class="text-muted mb-1">Trạng thái:</p>
            <p>
                @if($product->is_active)
                    <span class="badge badge-info">Đang bán</span>
                @else
                    <span class="badge badge-secondary">Không khả dụng</span>
                @endif
            </p>
        </div>

        <div class="mt-4">
            @if($product->is_active && $product->quantity > 0)
                @auth
                    @if(Auth::user()->hasVerifiedEmail())
                        <form action="{{ route('user.cart.add', $product) }}" method="POST" class="d-flex">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" class="form-control mr-2" style="width: 80px;">
                            <button type="submit" class="btn btn-primary btn-lg flex-fill">
                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-envelope"></i> Vui lòng <a href="{{ route('verification.notice') }}">xác thực email</a> để thêm sản phẩm vào giỏ hàng.
                        </div>
                    @endif
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-sign-in-alt"></i> Vui lòng <a href="{{ route('login') }}">đăng nhập</a> để thêm sản phẩm vào giỏ hàng.
                    </div>
                @endauth
            @else
                <button class="btn btn-secondary btn-lg btn-block" disabled>
                    Sản phẩm không khả dụng
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
