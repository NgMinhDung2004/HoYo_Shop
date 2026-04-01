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
    <div class="horizontal-scroll-strip">
        @foreach ($products as $product)
            <div class="horizontal-scroll-item shopee-product-wrap">
                @if($product->is_active && $product->quantity > 0)
                    <a href="{{ route('products.show', $product->id) }}" class="shopee-product-tile">
                        <div class="shopee-product-img-wrap">
                            @if($product->image)
                                <img src="/images/products/{{ basename($product->image) }}" alt="{{ $product->name }}" loading="lazy" onerror="this.style.display='none';">
                            @endif
                        </div>
                        <div class="shopee-product-body">
                            <div class="shopee-product-title">{{ $product->name }}</div>
                            <div class="shopee-product-price">₫{{ number_format($product->price, 0, ',', '.') }}</div>
                            @if(optional($product->category)->name)
                                <div class="shopee-product-meta">{{ $product->category->name }}</div>
                            @endif
                        </div>
                    </a>
                @else
                    <div class="shopee-product-tile shopee-product-tile--disabled">
                        <div class="shopee-product-img-wrap">
                            @if($product->image)
                                <img src="/images/products/{{ basename($product->image) }}" alt="{{ $product->name }}" loading="lazy" onerror="this.style.display='none';">
                            @endif
                            <span class="shopee-product-badge">Hết hàng</span>
                        </div>
                        <div class="shopee-product-body">
                            <div class="shopee-product-title">{{ $product->name }}</div>
                            <div class="shopee-product-price">₫{{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
@endsection
