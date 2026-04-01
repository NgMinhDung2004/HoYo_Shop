@extends('layouts.admin')

@section('title', 'Đơn hàng')

@section('content')
<div class="page-header">
    <h2>Đơn hàng</h2>
    <div class="d-flex align-items-center flex-wrap gap-2">
        <span class="text-muted small mb-0">Quản lý trạng thái đơn hàng</span>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 90px;">Mã</th>
                        <th>Khách hàng</th>
                        <th>Địa chỉ</th>
                        <th style="width: 170px;">Trạng thái</th>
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
                                <div><strong>{{ $order->user?->name ?? '—' }}</strong></div>
                                <div class="text-muted small">{{ $order->user?->email ?? '' }}</div>
                            </td>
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
                            <td class="align-middle text-center text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show', $order->id) }}">Xem</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Chưa có đơn hàng.</td>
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

