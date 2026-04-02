<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HoYo Shop')</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; padding-top: 56px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; }
        .page-header h2 { margin: 0; font-size: 1.5rem; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); border-radius: 0.75rem; overflow: hidden; }
        main .form-control { border-radius: 0.5rem; }
        main { flex: 1; }
        footer { margin-top: auto; }

        main .btn-primary {
            background: #81C784;
            border-color: #81C784;
            border-radius: 0.5rem;
        }
        main .btn-primary:hover {
            background: #66BB6A;
            border-color: #66BB6A;
        }

        header .navbar {
            background: linear-gradient(90deg, #81C784, #66BB6A); /* xanh lá cây nhạt */
        }
        header .navbar .navbar-brand,
        header .navbar .nav-link {
            color: #fff !important;
        }
        .nav-link-btn {
            background: none;
            border: none;
            padding: 0;
            margin: 0;
            color: #fff;
            cursor: pointer;
        }
        .nav-link-btn:hover,
        .nav-link-btn:focus {
            text-decoration: underline;
            color: #e8f5e9;
        }
        header .navbar .nav-link.active:not(.nav-pill-link) {
            font-weight: 600;
            text-decoration: underline;
        }

        footer.bg-novashop {
            background: #66BB6A;
            color: #fff;
        }

        .btn-view-detail {
            padding: 0.6rem 1.5rem;
            border-radius: 999px;
            font-weight: 500;
        }
        .btn-primary.btn-view-detail {
            background: #81C784;
            border-color: #81C784;
        }
        .btn-primary.btn-view-detail:hover {
            background: #66BB6A;
            border-color: #66BB6A;
        }
        .btn-outline-primary.btn-view-detail {
            color: #81C784;
            border-color: #81C784;
        }
        .btn-outline-primary.btn-view-detail:hover {
            background: #81C784;
            color: #fff;
        }

        /* Nút Giỏ hàng / Đơn hàng trên trang chủ — cùng độ nổi, cùng kích thước */
        .home-quick-actions .btn-home-quick {
            border-radius: 999px;
            font-weight: 600;
            padding: 0.55rem 1.35rem;
            min-height: 2.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(46, 125, 50, 0.2);
            transition: box-shadow 0.2s ease, transform 0.15s ease, background-color 0.15s ease, border-color 0.15s ease;
        }
        .home-quick-actions .btn-home-quick:hover {
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.28);
            transform: translateY(-1px);
        }
        .home-quick-actions .btn-home-quick--solid {
            background: #81c784;
            border: 2px solid #81c784;
            color: #fff;
        }
        .home-quick-actions .btn-home-quick--solid:hover {
            background: #66bb6a;
            border-color: #66bb6a;
            color: #fff;
        }
        .home-quick-actions .btn-home-quick--solid:focus {
            box-shadow: 0 4px 16px rgba(46, 125, 50, 0.2), 0 0 0 0.2rem rgba(129, 199, 132, 0.35);
        }
        .home-quick-actions .btn-home-quick--outline {
            background: #fff;
            border: 2px solid #81c784;
            color: #2e7d32;
        }
        .home-quick-actions .btn-home-quick--outline:hover {
            background: #e8f5e9;
            border-color: #66bb6a;
            color: #1b5e20;
        }
        .home-quick-actions .btn-home-quick .badge {
            font-weight: 700;
        }

        /* Lưới sản phẩm: cột thẳng hàng; giá ở cùng một đường kẻ ngang trong hàng */
        .product-card-col {
            display: flex;
        }
        .card.product-card {
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        .product-card .card-body {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }
        .product-card-desc {
            flex: 1 1 auto;
            min-height: 0;
        }

        /* Danh mục / sản phẩm cuộn ngang */
        .horizontal-scroll-strip {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            gap: 1rem;
            padding: 0.35rem 0 1rem;
            margin: 0 -0.25rem;
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
        }
        .horizontal-scroll-strip::-webkit-scrollbar {
            height: 8px;
        }
        .horizontal-scroll-strip::-webkit-scrollbar-thumb {
            background: rgba(102, 187, 106, 0.45);
            border-radius: 999px;
        }
        .horizontal-scroll-item {
            flex: 0 0 auto;
        }
        /* Danh mục kiểu Shopee: icon vuốt góc + nhãn 2 dòng */
        .shopee-cat-section {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1rem 0.25rem 0.85rem;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.06);
        }
        .shopee-cat-section .horizontal-scroll-strip {
            padding-bottom: 0.35rem;
            margin: 0;
        }
        .shopee-cat-tile-wrap {
            flex: 0 0 auto;
            width: 5.85rem;
        }
        .shopee-cat-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none !important;
            color: rgba(0, 0, 0, 0.87) !important;
            padding: 0.4rem 0.2rem;
            border-radius: 0.5rem;
            transition: transform 0.15s ease, box-shadow 0.15s ease, color 0.15s ease;
        }
        .shopee-cat-tile:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            color: #ee4d2d !important;
        }
        .shopee-cat-icon-wrap {
            width: 3.65rem;
            height: 3.65rem;
            border-radius: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.45rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .shopee-cat-letter {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            line-height: 1;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
        }
        .shopee-cat-label {
            font-size: 0.72rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
            max-width: 100%;
        }

        /* Thẻ sản phẩm ngang kiểu Shopee */
        .shopee-product-wrap {
            flex: 0 0 auto;
            width: 9.5rem;
        }
        .shopee-product-tile {
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 0.35rem;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.09);
            text-decoration: none !important;
            color: inherit;
            height: 100%;
            transition: box-shadow 0.2s ease, transform 0.15s ease;
        }
        .shopee-product-tile:hover:not(.shopee-product-tile--disabled) {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        .shopee-product-tile--disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .shopee-product-img-wrap {
            position: relative;
            width: 100%;
            padding-bottom: 100%;
            background: #fafafa;
        }
        .shopee-product-img-wrap img {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            max-width: 92%;
            max-height: 92%;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .shopee-product-body {
            padding: 0.45rem 0.5rem 0.55rem;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }
        .shopee-product-title {
            font-size: 0.78rem;
            line-height: 1.35;
            color: rgba(0, 0, 0, 0.87);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6em;
            margin-bottom: 0.35rem;
        }
        .shopee-product-price {
            font-size: 0.9rem;
            font-weight: 700;
            color: #ee4d2d;
            margin-top: auto;
        }
        .shopee-product-meta {
            font-size: 0.65rem;
            color: rgba(0, 0, 0, 0.45);
            margin-top: 0.2rem;
        }
        .shopee-product-badge {
            position: absolute;
            bottom: 0.35rem;
            left: 0.35rem;
            font-size: 0.62rem;
            padding: 0.12rem 0.35rem;
            background: rgba(0, 0, 0, 0.55);
            color: #fff;
            border-radius: 0.15rem;
        }

        /* Danh sách sản phẩm dạng grid giống Shopee */
        .shopee-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
        @media (min-width: 576px) {
            .shopee-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 992px) {
            .shopee-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        }

        .shopee-card {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.09);
            border-radius: 0.2rem;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            color: inherit;
            transition: transform 0.15s ease, box-shadow 0.2s ease, border-color 0.15s ease;
        }
        .shopee-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            border-color: rgba(238, 77, 45, 0.65);
        }
        .shopee-card--disabled {
            opacity: 0.72;
            cursor: not-allowed;
        }
        .shopee-card--disabled:hover {
            transform: none;
            box-shadow: none;
            border-color: rgba(0, 0, 0, 0.09);
        }

        .shopee-card-img {
            position: relative;
            width: 100%;
            padding-bottom: 100%;
            background: #fafafa;
        }
        .shopee-card-img img {
            position: absolute;
            inset: 0;
            margin: auto;
            max-width: 100%;
            max-height: 100%;
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #fff;
        }
        .shopee-tag {
            position: absolute;
            top: 0.35rem;
            left: 0.35rem;
            font-size: 0.62rem;
            font-weight: 700;
            padding: 0.12rem 0.35rem;
            border-radius: 0.15rem;
            background: #ee4d2d;
            color: #fff;
            letter-spacing: 0.2px;
        }
        .shopee-tag--sub {
            background: rgba(0, 0, 0, 0.55);
            font-weight: 600;
            max-width: calc(100% - 0.7rem);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .shopee-card-body {
            padding: 0.45rem 0.55rem 0.6rem;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }
        .shopee-card-title {
            font-size: 0.92rem;
            line-height: 1.35;
            font-weight: 700;
            color: rgba(0, 0, 0, 0.87);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.7em;
        }
        .shopee-card-desc {
            margin-top: 0.2rem;
            font-size: 0.72rem;
            line-height: 1.35;
            color: rgba(0, 0, 0, 0.62);
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 4.05em; /* 3 lines */
        }
        .shopee-card-bottom {
            margin-top: auto;
            padding-top: 0.35rem;
        }
        .shopee-card-price {
            font-size: 0.95rem;
            font-weight: 800;
            color: #ee4d2d;
        }
        .shopee-card-meta {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
            margin-top: 0.15rem;
            font-size: 0.68rem;
            color: rgba(0, 0, 0, 0.55);
        }
        .shopee-chip {
            display: inline-flex;
            align-items: center;
            font-size: 0.62rem;
            font-weight: 700;
            padding: 0.12rem 0.35rem;
            border-radius: 999px;
            background: rgba(238, 77, 45, 0.1);
            color: #ee4d2d;
            margin-top: 0.35rem;
            width: fit-content;
            max-width: 100%;
        }
        .shopee-chip span {
            display: inline-block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100%;
        }

        /* Nút phụ kiểu mall (viền cam Shopee, không đổi màu primary site trong main) */
        .btn-shopee-ghost {
            border-radius: 0.2rem;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.45rem 0.9rem;
            border: 1px solid #ee4d2d;
            color: #ee4d2d !important;
            background: #fff;
            text-decoration: none !important;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .btn-shopee-ghost:hover {
            background: #fff5f4;
            color: #d73211 !important;
        }

        /* Navbar: nút pill nổi (Trang chủ, Danh mục, Giỏ hàng, Đơn hàng) */
        .nav-pill-link {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .4rem .95rem;
            border-radius: 999px;
            margin: .15rem .1rem .15rem 0;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.55);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
            color: #fff !important;
            font-weight: 600;
            text-decoration: none !important;
            transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
        }
        .nav-pill-link:hover {
            background: rgba(255, 255, 255, 0.35);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            color: #fff !important;
            transform: translateY(-1px);
        }
        .nav-item.active .nav-pill-link {
            background: rgba(255, 255, 255, 0.4);
            border-color: #fff;
        }
        .nav-pill-icon {
            width: 26px;
            height: 26px;
            flex: 0 0 auto;
            filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.15));
        }
        .nav-cart-badge {
            font-size: .72rem;
            padding: .32rem .5rem;
            line-height: 1;
            background: #fff !important;
            color: #2e7d32 !important;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">HoYo Shop</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item {{ request()->routeIs('welcome') ? 'active' : '' }}">
                    <a class="nav-link nav-pill-link py-2" href="{{ url('/') }}">
                        <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span>Trang chủ</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('user.categories.*') ? 'active' : '' }}">
                    <a class="nav-link nav-pill-link py-2" href="{{ route('user.categories.index') }}">
                        <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="3" width="7.5" height="7.5" rx="1"/>
                            <rect x="13.5" y="3" width="7.5" height="7.5" rx="1"/>
                            <rect x="3" y="13.5" width="7.5" height="7.5" rx="1"/>
                            <rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1"/>
                        </svg>
                        <span>Danh mục</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('user.cart.*') ? 'active' : '' }}">
                    <a class="nav-link nav-pill-link py-2" href="{{ route('user.cart.index') }}">
                        <svg class="nav-pill-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M6.5 9.5H21l-1.6 8.1a2 2 0 0 1-2 1.6H9a2 2 0 0 1-2-1.6L4 4H2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 22a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" fill="currentColor"/>
                            <path d="M17.5 22a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" fill="currentColor"/>
                        </svg>
                        <span>Giỏ hàng</span>
                        @auth
                            @if(Auth::user()->hasVerifiedEmail() && Auth::user()->cart)
                                <span class="badge badge-pill nav-cart-badge">{{ Auth::user()->cart->total_items }}</span>
                            @endif
                        @endauth
                    </a>
                </li>
                @auth
                    @if(Auth::user()->hasVerifiedEmail())
                        <li class="nav-item {{ request()->routeIs('user.orders.*') ? 'active' : '' }}">
                            <a class="nav-link nav-pill-link py-2" href="{{ route('user.orders.index') }}">
                                <svg class="nav-pill-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                                    <line x1="9" y1="12" x2="15" y2="12"/>
                                    <line x1="9" y1="16" x2="15" y2="16"/>
                                    <line x1="9" y1="20" x2="13" y2="20"/>
                                </svg>
                                <span>Đơn hàng</span>
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <span class="nav-link">Xin chào, {{ Auth::user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="form-inline">
                            @csrf
                            <button type="submit" class="nav-link-btn nav-link">Đăng xuất</button>
                        </form>
                    </li>
                @endauth
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Đăng ký</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
                    </li>
                @endguest
            </ul>
        </div>
        </div>
    </nav>
    </header>

    <main class="py-4">
        <div class="container">
            @php
                $successMessage = session()->pull('success');
                $errorMessage = session()->pull('error');
            @endphp
            @if ($successMessage)
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ $successMessage }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif
            @if ($errorMessage)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ $errorMessage }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer class="bg-novashop py-4 mt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-left">
                    <a href="{{ url('/') }}" class="text-white">HoYo Shop</a>
                </div>
                <div class="col-md-6 text-center text-md-right small">
                    &copy; {{ date('Y') }} HoYo Shop. Tất cả quyền được bảo lưu.
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script>
        $(function() {
            setTimeout(function() { $('.alert').alert('close'); }, 3000);
        });
    </script>
    @stack('scripts')
</body>
</html>
