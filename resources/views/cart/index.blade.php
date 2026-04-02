@extends('layouts.user')

@section('title', 'Giỏ hàng - HoYo Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <h2>Giỏ hàng của bạn</h2>
    </div>

    @if($cart && $cart->items->count() > 0)
        <div class="row">
            <div class="col-md-8">
                <div class="card" style="border: 0; border-radius: 14px; box-shadow: 0 0.125rem 0.35rem rgba(0,0,0,0.06);">
                    <div class="card-body" style="padding: 1.25rem;">
                        @foreach($cart->items as $item)
                            <div class="row align-items-center mb-3 pb-3 border-bottom">
                                <div class="col-md-2">
                                    @if($item->product->image)
                                        <div style="height: 80px; width: 80px; border-radius: 0.375rem; position: relative;">
                                            <img
                                                src="/images/products/{{ basename($item->product->image) }}"
                                                alt="{{ $item->product->name }}"
                                                class="img-fluid rounded"
                                                style="height: 80px; width: 80px; object-fit: contain;"
                                                onerror="this.style.display='none'; this.parentElement.querySelector('.img-placeholder').style.display='flex';"
                                            >
                                            <div
                                                class="img-placeholder bg-light d-flex align-items-center justify-content-center"
                                                style="height: 80px; width: 80px; border-radius: 0.375rem; display: none;"
                                            >
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 80px; width: 80px; border-radius: 0.375rem;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-1">{{ $item->product->name }}</h6>
                                    <small class="text-muted">{{ number_format($item->price, 0, ',', '.') }} VND</small>
                                </div>
                                <div class="col-md-3">
                                    <form action="{{ route('user.cart.update', $item) }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm" style="width: 80px;">
                                        <button type="submit" class="btn btn-sm btn-outline-primary ml-2">Cập nhật</button>
                                    </form>
                                </div>
                                <div class="col-md-2 text-right">
                                    <strong>{{ number_format($item->subtotal, 0, ',', '.') }} VND</strong>
                                </div>
                                <div class="col-md-1 text-right">
                                    <form action="{{ route('user.cart.remove', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card" style="border: 0; border-radius: 14px; box-shadow: 0 0.125rem 0.35rem rgba(0,0,0,0.06);">
                    <div class="card-header" style="background: #ffffff; border-bottom: 1px solid rgba(0,0,0,0.06);">
                        <h5 class="mb-0">Tóm tắt đơn hàng</h5>
                    </div>
                    <div class="card-body" style="padding: 1.25rem;">
                        @php
                            $summary = $checkoutSummary ?? null;
                            $subtotal = (float) $cart->total;
                            $discountAmount = (float) ($summary['discount_amount'] ?? 0);
                            $shippingFee = (float) ($summary['shipping_fee'] ?? 30000);
                            $grandTotal = (float) ($summary['grand_total'] ?? ($subtotal - $discountAmount + $shippingFee));
                            $discountLabel = $summary['discount_label'] ?? '';
                            $shippingLabel = $summary['shipping_label'] ?? 'Vận chuyển tiêu chuẩn';
                            $addr = $summary['address'] ?? [];
                            $discountCodeValue = old('discount_code', $summary['discount_code'] ?? '');
                            $shippingCodeValue = old('shipping_code', $summary['shipping_code'] ?? '');
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span>Tổng sản phẩm:</span>
                            <span>{{ $cart->total_items }} sản phẩm</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Tạm tính:</span>
                            <span>{{ number_format($subtotal, 0, ',', '.') }} VND</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Giảm giá:</span>
                            <span class="text-success">
                                @if($discountAmount > 0)
                                    -{{ number_format($discountAmount, 0, ',', '.') }} VND
                                    <small class="text-muted d-block">{{ $discountLabel }}</small>
                                @else
                                    <span class="text-muted">Chưa áp dụng</span>
                                @endif
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Vận chuyển:</span>
                            <span>
                                {{ number_format($shippingFee, 0, ',', '.') }} VND
                                @if($shippingLabel)
                                    <small class="text-muted d-block">{{ $shippingLabel }}</small>
                                @endif
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Tổng thanh toán:</strong>
                            <strong class="text-primary">{{ number_format($grandTotal, 0, ',', '.') }} VND</strong>
                        </div>

                        <form action="{{ route('user.cart.checkout') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="small text-muted mb-1">Mã giảm giá</label>
                                <input
                                    type="text"
                                    name="discount_code"
                                    class="form-control form-control-sm"
                                    placeholder="Ví dụ: WELCOME10, VIP20, SAVE50K, SEASON15"
                                    value="{{ $discountCodeValue }}"
                                >
                                @error('discount_code')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="small text-muted mb-1">Mã vận chuyển</label>
                                <select name="shipping_code" class="form-control form-control-sm">
                                    <option value="" {{ $shippingCodeValue === '' ? 'selected' : '' }}>SHIP_STD (Tiêu chuẩn - 30.000đ)</option>
                                    <option value="STANDARD" {{ $shippingCodeValue === 'STANDARD' ? 'selected' : '' }}>STANDARD (30.000đ)</option>
                                    <option value="SHIPFREE" {{ $shippingCodeValue === 'SHIPFREE' ? 'selected' : '' }}>SHIPFREE (0đ)</option>
                                    <option value="FREE" {{ $shippingCodeValue === 'FREE' ? 'selected' : '' }}>FREE (0đ)</option>
                                    <option value="FAST" {{ $shippingCodeValue === 'FAST' ? 'selected' : '' }}>FAST (45.000đ)</option>
                                    <option value="SHIP_FAST" {{ $shippingCodeValue === 'SHIP_FAST' ? 'selected' : '' }}>SHIP_FAST (45.000đ)</option>
                                </select>
                                @error('shipping_code')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="small text-muted mb-1">Vị trí / Địa chỉ nhận hàng</label>

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <input
                                            type="text"
                                            name="province"
                                            class="form-control form-control-sm"
                                            placeholder="Tỉnh/Thành phố"
                                            value="{{ old('province', $addr['province'] ?? '') }}"
                                        >
                                        @error('province')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input
                                            type="text"
                                            name="district"
                                            class="form-control form-control-sm"
                                            placeholder="Quận/Huyện"
                                            value="{{ old('district', $addr['district'] ?? '') }}"
                                        >
                                        @error('district')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input
                                            type="text"
                                            name="ward"
                                            class="form-control form-control-sm"
                                            placeholder="Phường/Xã"
                                            value="{{ old('ward', $addr['ward'] ?? '') }}"
                                        >
                                        @error('ward')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input
                                            type="text"
                                            name="street_address"
                                            class="form-control form-control-sm"
                                            placeholder="Số nhà, đường..."
                                            value="{{ old('street_address', $addr['street_address'] ?? '') }}"
                                        >
                                        @error('street_address')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="small text-muted mb-1 d-block">Phương thức thanh toán</label>
                                <div class="btn-group btn-group-sm d-flex" role="group" aria-label="Payment method">
                                    <button type="submit" name="payment_method" value="momo" class="btn btn-primary" style="border-radius: 10px 0 0 10px;">
                                        Thanh toán MoMo
                                    </button>
                                    <button type="submit" name="payment_method" value="cod" class="btn btn-outline-primary" style="border-radius: 0 10px 10px 0;">
                                        Thanh toán COD
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-2">MoMo sẽ chuyển bạn sang trang thanh toán test.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <!-- SVG icon giỏ hàng (không dùng font icon) -->
            <svg width="72" height="72" viewBox="0 0 24 24" class="text-muted mb-3" aria-hidden="true">
                <path d="M6.5 9.5H21l-1.6 8.1a2 2 0 0 1-2 1.6H9a2 2 0 0 1-2-1.6L4 4H2"
                      fill="none" stroke="#9aa4ad" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9.5 22a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" fill="#9aa4ad"/>
                <path d="M17.5 22a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" fill="#9aa4ad"/>
            </svg>
            <h4>Giỏ hàng trống</h4>
            <p class="text-muted">Bạn chưa có sản phẩm nào trong giỏ hàng.</p>
            <a href="{{ route('welcome') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    @endif
</div>
@endsection