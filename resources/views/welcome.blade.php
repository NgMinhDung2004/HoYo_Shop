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

@if($products->isEmpty())
    <p class="text-muted mb-0">Chưa có sản phẩm nào.</p>
@else
    <div class="shopee-grid">
        @foreach ($products as $product)
            @php
                $isAvailable = (bool) $product->is_active && (int) $product->quantity > 0;
                $categoryName = optional($product->category)->name;
                $href = auth()->check() ? route('products.show', $product->id) : route('login');
            @endphp

            @if($isAvailable)
                <a href="{{ $href }}" class="shopee-card">
                    <div class="shopee-card-img">
                        @if($product->image)
                            <img src="/images/products/{{ basename($product->image) }}" alt="{{ $product->name }}" loading="lazy" onerror="this.style.display='none';">
                        @endif
                    </div>
                    <div class="shopee-card-body">
                        <div class="shopee-card-title">{{ $product->name }}</div>
                        <div class="shopee-card-desc">
                            {{ \Illuminate\Support\Str::limit((string) $product->description, 120) }}
                        </div>
                        <div class="shopee-card-bottom">
                            <div class="shopee-card-price">₫{{ number_format($product->price, 0, ',', '.') }}</div>
                            <div class="shopee-card-meta">
                                <span>{{ $categoryName ?: 'HoYo Shop' }}</span>
                                <span>{{ auth()->check() ? 'Xem chi tiết' : 'Đăng nhập để xem' }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @else
                <div class="shopee-card shopee-card--disabled">
                    <div class="shopee-card-img">
                        @if($product->image)
                            <img src="/images/products/{{ basename($product->image) }}" alt="{{ $product->name }}" loading="lazy" onerror="this.style.display='none';">
                        @endif
                        <span class="shopee-tag shopee-tag--sub">Hết hàng</span>
                    </div>
                    <div class="shopee-card-body">
                        <div class="shopee-card-title">{{ $product->name }}</div>
                        <div class="shopee-card-desc">
                            {{ \Illuminate\Support\Str::limit((string) $product->description, 120) }}
                        </div>
                        <div class="shopee-card-bottom">
                            <div class="shopee-card-price">₫{{ number_format($product->price, 0, ',', '.') }}</div>
                            @if($categoryName)
                                <div class="shopee-chip"><span>{{ $categoryName }}</span></div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif

<div class="d-flex justify-content-center mt-4">
    {{ $products->links() }}
</div>
@endsection
