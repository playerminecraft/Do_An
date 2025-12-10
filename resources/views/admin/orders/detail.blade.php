@extends('pages.layouts.page')

@section('content')
<div class="container py-4">
    <h1 class="h4 fw-bold text-dark mb-4">Chi tiết đơn hàng</h1>

    <div class="card border mb-4">
        <div class="card-body">
            <p><strong>Mã đơn hàng:</strong> DH{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</p>
            <p><strong>Khách hàng:</strong> {{ $order->customer->company_name }}</p>
            <p><strong>Người liên hệ:</strong> {{ $order->customer->contact_name }}</p>
            <p><strong>Email:</strong> {{ $order->customer->email }}</p>
            <p><strong>Số điện thoại:</strong> {{ $order->customer->phone }}</p>
            <p><strong>Ngày đặt:</strong> {{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</p>
            @php
                // Bộ lọc trạng thái đơn hàng
                $statusLabels = [
                    'waiting_confirmation' => 'Chờ xác nhận',
                    'confirmed'            => 'Đã xác nhận',
                    'shipping'             => 'Đang giao hàng',
                    'delivered'            => 'Đã giao hàng',
                    'completed'            => 'Hoàn tất',
                    'cancelled'            => 'Đã hủy',
                ];

                // Bộ lọc trạng thái thanh toán
                $paymentStatusLabels = [
                    'unpaid'           => 'Chưa thanh toán',
                    'waiting_transfer' => 'Chờ chuyển khoản',
                    'paid'             => 'Đã thanh toán',
                ];
            @endphp

            <p><strong>Trạng thái đơn hàng:</strong> {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</p>
            <p><strong>Trạng thái thanh toán:</strong> {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}</p>

        </div>
    </div>

    <div class="card border mb-4">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0 fw-bold text-dark">Sản phẩm đặt</h5>
        </div>
        <div class="card-body">
            @if($product)
                <p>- {{ $product->product_name }}, {{ $order->orderDetails->first()->quantity }} {{ $product->unit->unit_name ?? '' }}</p>
            @else
                <p class="text-muted">Không có sản phẩm nào trong đơn hàng</p>
            @endif
        </div>
    </div>

    @if($order->note)
    <div class="card border mb-4">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0 fw-bold text-dark">Ghi chú</h5>
        </div>
        <div class="card-body">
            <p>{{ $order->note }}</p>
        </div>
    </div>
    @endif
</div>
@endsection
