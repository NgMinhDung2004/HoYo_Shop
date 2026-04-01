@extends('layouts.user')

@section('title', 'Danh mục - HoYo Shop')

@section('content')
@php
    $categoryGradients = [
        'linear-gradient(145deg, #ff6b6b 0%, #ee5a24 100%)',
        'linear-gradient(145deg, #81C784 0%, #43A047 100%)',
        'linear-gradient(145deg, #667eea 0%, #764ba2 100%)',
        'linear-gradient(145deg, #4facfe 0%, #00f2fe 100%)',
        'linear-gradient(145deg, #fa709a 0%, #fee140 100%)',
        'linear-gradient(145deg, #a8edea 0%, #6dd5ed 100%)',
        'linear-gradient(145deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%)',
        'linear-gradient(145deg, #fbc2eb 0%, #a6c1ee 100%)',
    ];
@endphp
<div class="mb-4 d-flex flex-column flex-sm-row flex-sm-wrap align-items-sm-start justify-content-sm-between">
    <h1 class="mb-3 mb-sm-0">Tìm sản phẩm theo danh mục</h1>
    <a href="{{ route('products.index') }}" class="btn-shopee-ghost align-self-sm-center text-nowrap">
        Tất cả sản phẩm
    </a>
</div>

@if($categories->isEmpty())
    <p class="text-muted">Chưa có danh mục nào.</p>
@else
    <div class="shopee-cat-section">
        <div class="horizontal-scroll-strip">
            @foreach ($categories as $category)
                @php
                    $gradient = $categoryGradients[$loop->index % count($categoryGradients)];
                    $letter = Str::upper(Str::substr($category->name, 0, 1));
                @endphp
                <div class="horizontal-scroll-item shopee-cat-tile-wrap">
                    <a
                        href="{{ route('products.index', ['category_id' => $category->id]) }}"
                        class="shopee-cat-tile"
                        title="{{ $category->name }}"
                    >
                        <div class="shopee-cat-icon-wrap" style="background: {{ $gradient }}">
                            <span class="shopee-cat-letter">{{ $letter }}</span>
                        </div>
                        <span class="shopee-cat-label">{{ $category->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
