@extends('layouts.user')

@section('title', 'Đơn hàng - HoYo Shop')

@section('content')
<div class="mb-4">
    <h1 class="mb-2">Đơn hàng của bạn</h1>
    <p class="text-muted mb-0">Theo dõi trạng thái đơn hàng và lịch sử mua sắm.</p>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 90px;">Mã</th>
                        <th>Địa chỉ</th>
                        <th style="width: 160px;">Trạng thái</th>
                        <th style="width: 160px;" class="text-right">Tổng tiền</th>
                        <th style="width: 140px;">Thời gian</th>
                        <th style="width: 90px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="align-middle">#{{ $order->id }}</td>
                            <td class="align-middle">
                                {{ $order->street_address }}, {{ $order->ward }}, {{ $order->district }}, {{ $order->province }}
                            </td>
                            <td class="align-middle">
                                @php($label = \App\Models\Order::STATUSES[$order->status] ?? $order->status)
                                <span class="badge badge-info">{{ $label }}</span>
                            </td>
                            <td class="align-middle text-right">
                                <strong>{{ number_format($order->total, 0, ',', '.') }} VND</strong>
                            </td>
                            <td class="align-middle text-muted">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="align-middle text-center">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('user.orders.show', $order->id) }}">Xem</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Bạn chưa có đơn hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($orders->hasPages())
        <div class="card-footer">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection

