@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="page-header">
    <h2>Chi tiết đơn hàng #{{ $order->id }}</h2>
    <div>
        <a class="btn btn-outline-primary" href="{{ route('admin.orders.index') }}">Quay lại</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <h6 class="text-muted mb-2">Khách hàng</h6>
                <div><strong>{{ $order->user?->name ?? '—' }}</strong></div>
                <div class="text-muted small">{{ $order->user?->email ?? '' }}</div>
            </div>
            <div class="col-md-6 mb-3">
                <h6 class="text-muted mb-2">Thanh toán</h6>
                <div class="mb-2">
                    <span class="badge badge-light">
                        {{ ($order->payment_method ?? '—') === 'momo' ? 'MoMo' : (($order->payment_method ?? '') === 'cod' ? 'COD' : '—') }}
                    </span>
                    @php($pStatus = $order->payment_status ?? 'unpaid')
                    @if($pStatus === 'paid')
                        <span class="badge badge-success">Đã thanh toán</span>
                    @elseif($pStatus === 'failed')
                        <span class="badge badge-danger">Thất bại</span>
                    @else
                        <span class="badge badge-secondary">Chưa thanh toán</span>
                    @endif
                    @if($order->paid_at)
                        <div class="text-muted small mt-1">Paid at: {{ $order->paid_at->format('d/m/Y H:i') }}</div>
                    @endif
                    @if(($order->payment_method ?? '') === 'momo' && ($order->momo_order_id || $order->momo_trans_id))
                        <div class="text-muted small mt-1">
                            MoMo order: <code>{{ $order->momo_order_id }}</code>
                            @if($order->momo_trans_id)
                                <span class="ml-2">trans: <code>{{ $order->momo_trans_id }}</code></span>
                            @endif
                        </div>
                    @endif
                </div>

                <h6 class="text-muted mb-2">Trạng thái đơn hàng</h6>
                @php($statuses = \App\Models\Order::STATUSES)
                @php($currentLabel = $statuses[$order->status] ?? $order->status)
                <span class="badge badge-info mb-2">{{ $currentLabel }}</span>
                <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="mt-2">
                    @csrf
                    @method('PATCH')
                    <div class="form-group mb-2">
                        <select name="status" class="form-control form-control-sm">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Cập nhật trạng thái</button>
                </form>
            </div>
        </div>

        <hr>

        <h6 class="text-muted mb-2">Địa chỉ nhận hàng</h6>
        <div>
            {{ $order->street_address }}, {{ $order->ward }}, {{ $order->district }}, {{ $order->province }}
        </div>

        <div class="mt-3 d-flex justify-content-between">
            <div class="text-muted">
                Tạm tính: {{ number_format($order->subtotal, 0, ',', '.') }} VND
                <br>
                Giảm: {{ $order->discount_amount > 0 ? number_format($order->discount_amount, 0, ',', '.') . ' VND' : '0 VND' }}
                <br>
                Ship: {{ number_format($order->shipping_fee, 0, ',', '.') }} VND
            </div>
            <div class="text-right">
                <div class="text-muted">Tổng thanh toán</div>
                <div><strong class="text-primary">{{ number_format($order->total, 0, ',', '.') }} VND</strong></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Danh sách sản phẩm</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 90px;">Hình</th>
                        <th>Tên</th>
                        <th style="width: 80px;" class="text-right">SL</th>
                        <th style="width: 140px;" class="text-right">Giá</th>
                        <th style="width: 160px;" class="text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td class="align-middle">
                                @if($item->product_image)
                                    <img src="/images/products/{{ $item->product_image }}" alt="{{ $item->product_name }}" class="img-thumbnail" style="max-height: 50px; max-width: 60px; object-fit: cover;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="align-middle">{{ $item->product_name }}</td>
                            <td class="align-middle text-right">{{ $item->quantity }}</td>
                            <td class="align-middle text-right">{{ number_format($item->price, 0, ',', '.') }} VND</td>
                            <td class="align-middle text-right"><strong>{{ number_format($item->line_total, 0, ',', '.') }} VND</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

