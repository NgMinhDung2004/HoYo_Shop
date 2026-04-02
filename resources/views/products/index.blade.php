@extends('layouts.user')

@section('title', 'Danh sách sản phẩm - HoYo Shop')

@section('content')
<div class="mb-4 d-flex flex-wrap align-items-start justify-content-between">
    <div class="mb-3 mb-md-0 pr-md-3">
        <h1 class="mb-2">Danh sách sản phẩm</h1>
        @if($selectedCategory)
            <p class="text-muted small mb-0">Danh mục: <strong class="text-dark">{{ $selectedCategory->name }}</strong></p>
        @endif
    </div>
    @if($selectedCategory)
        <a href="{{ route('products.index') }}" class="btn-shopee-ghost text-nowrap align-self-md-start">
            Xem tất cả
        </a>
    @endif
</div>

@if($products->isEmpty())
    <p class="text-muted mb-0">Chưa có sản phẩm nào. Xem <a href="{{ route('user.categories.index') }}">danh mục</a>.</p>
@else
    <div class="shopee-grid">
        @foreach ($products as $product)
            @php
                $isAvailable = (bool) $product->is_active && (int) $product->quantity > 0;
                $categoryName = optional($product->category)->name;
            @endphp

            @if($isAvailable)
                <a href="{{ route('products.show', $product->id) }}" class="shopee-card">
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
                                <span>Còn {{ (int) $product->quantity }}</span>
                                <span>Xem chi tiết</span>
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
@endsection
