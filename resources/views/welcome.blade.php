@extends('layouts.user')

@section('title', 'HoYo shop')

@section('content')
<div class="mb-4">
    <div class="d-flex flex-wrap align-items-start justify-content-between">
        <div class="mb-3 mb-md-0 pr-md-3">
            <h1 class="mb-2">Chào mừng bạn đến với HoYo shop</h1>
            <p class="text-muted mb-0">Khám phá sản phẩm mới mỗi ngày.</p>
        </div>
        @auth
            @if(Auth::user()->hasVerifiedEmail())
                <div class="d-flex flex-wrap align-items-center home-quick-actions">
                    <a href="{{ route('user.cart.index') }}" class="btn btn-home-quick btn-home-quick--solid mr-2 mb-2 mb-md-0">
                        <svg width="22" height="22" viewBox="0 0 24 24" class="mr-2" aria-hidden="true" style="flex-shrink:0;">
                            <path d="M6.5 9.5H21l-1.6 8.1a2 2 0 0 1-2 1.6H9a2 2 0 0 1-2-1.6L4 4H2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 22a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" fill="currentColor"/>
                            <path d="M17.5 22a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" fill="currentColor"/>
                        </svg>
                        <span>Giỏ hàng</span>
                        @if(Auth::user()->cart)
                            <span class="badge badge-light text-success ml-2">{{ Auth::user()->cart->total_items }}</span>
                        @endif
                    </a>
                    <a href="{{ route('user.orders.index') }}" class="btn btn-home-quick btn-home-quick--outline mb-2 mb-md-0">Đơn hàng của tôi</a>
                </div>
            @endif
        @endauth
    </div>
</div>

<div class="row">
    @forelse ($products as $product)
    <div class="col-sm-6 col-md-4 col-lg-3 mb-4 product-card-col">
        <div class="card h-100 product-card">
            <div class="card-body text-center d-flex flex-column">
                @if($product->image)
                    <img src="/images/products/{{ basename($product->image) }}" alt="{{ $product->name }}" class="img-fluid mb-2 mx-auto" style="max-height: 120px; width: auto; object-fit: contain;" loading="lazy">
                @endif
                <h5 class="card-title mb-2">{{ $product->name }}</h5>
                <p class="card-text small text-muted product-card-desc mb-0">{{ Str::limit($product->description, 80) }}</p>
                <p class="card-text mb-1 mt-3"><strong>{{ number_format($product->price, 0, ',', '.') }}₫</strong></p>
                <p class="card-text small text-muted mb-2">Danh mục: {{ optional($product->category)->name }}</p>
                @auth
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-view-detail">Xem chi tiết</a>
                @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-view-detail">Đăng nhập để xem</a>
                @endauth
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <p class="text-muted">Chưa có sản phẩm nào.</p>
    </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $products->links() }}
</div>
@endsection
