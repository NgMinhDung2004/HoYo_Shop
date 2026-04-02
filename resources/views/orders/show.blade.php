@extends('layouts.user')

@section('title', 'Chi tiết đơn hàng - HoYo Shop')

@section('content')
<div class="mb-4">
    <h1 class="mb-2">Chi tiết đơn hàng #{{ $order->id }}</h1>
    <p class="text-muted mb-0">
        Đặt lúc: {{ $order->created_at->format('d/m/Y H:i') }}
    </p>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <h6 class="text-muted mb-2">Địa chỉ nhận hàng</h6>
                <div>{{ $order->street_address }}, {{ $order->ward }}, {{ $order->district }}, {{ $order->province }}</div>
            </div>
            <div class="col-md-6">
                <h6 class="text-muted mb-2">Trạng thái</h6>
                @php($label = \App\Models\Order::STATUSES[$order->status] ?? $order->status)
                <span class="badge badge-info">{{ $label }}</span>
                @if(($order->payment_method ?? '') === 'momo' && ($order->payment_status ?? '') !== 'paid' && in_array($order->status, ['awaiting_payment', 'payment_failed'], true))
                    <div class="mt-2">
                        <a href="{{ route('user.orders.momo.pay', $order->id) }}" class="btn btn-sm btn-primary" style="border-radius: 999px;">
                            Thanh toán lại MoMo
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 110px;">Sản phẩm</th>
                        <th>Tên</th>
                        <th style="width: 120px;" class="text-right">Giá</th>
                        <th style="width: 90px;">SL</th>
                        <th style="width: 160px;" class="text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="align-middle">
                                @if($item->product_image)
                                    <img src="/images/products/{{ $item->product_image }}" alt="{{ $item->product_name }}" class="img-thumbnail" style="max-height: 60px;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="align-middle">{{ $item->product_name }}</td>
                            <td class="align-middle text-right">{{ number_format($item->price, 0, ',', '.') }} VND</td>
                            <td class="align-middle">{{ $item->quantity }}</td>
                            <td class="align-middle text-right"><strong>{{ number_format($item->line_total, 0, ',', '.') }} VND</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-between">
            <div class="text-muted">
                @if($order->discount_code)
                    Giảm giá: {{ $order->discount_code }} ( -{{ number_format($order->discount_amount, 0, ',', '.') }} VND )
                @else
                    Giảm giá: Không áp dụng
                @endif
            </div>
            <div class="text-right">
                <div class="text-muted">Tổng thanh toán</div>
                <div><strong class="text-primary">{{ number_format($order->total, 0, ',', '.') }} VND</strong></div>
            </div>
        </div>
    </div>
</div>
@endsection

