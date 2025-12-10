@extends('pages.layouts.page')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold text-dark mb-3">
                <i class="fas fa-file-invoice me-3 text-success"></i>
                Chi tiết đơn hàng #{{ $order->id }}
            </h1>
        </div>
    </div>

    <div class="row">
        <!-- Order Info & Items -->
        <div class="col-lg-8">
            
            <!-- Customer Information -->
                <div class="card border shadow-sm mb-4">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            <i class="fas fa-user me-2 text-success"></i>
                            Thông tin khách hàng
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">

                            <div class="col-md-6  d-flex gap-1">
                                <label class="form-label fw-semibold text-muted mb-1">Họ và tên :</label>
                                <div class="fs-6 text-dark">{{ $order->contact_name }}</div>
                            </div>

                            <div class="col-md-6  d-flex gap-1">
                                <label class="form-label fw-semibold text-muted mb-1">Số điện thoại  :</label>
                                <div class="fs-6 text-dark">{{ $order->phone }}</div>
                            </div>

                            <div class="col-md-6  d-flex gap-1">
                                <label class="form-label fw-semibold text-muted mb-1">Địa chỉ giao hàng  :</label>
                                <div class="fs-6 text-dark">{{ $order->address }}</div>
                            </div>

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

                                $statusColors = [
                                    'waiting_confirmation' => 'bg-warning text-dark',
                                    'confirmed'            => 'bg-info text-dark',
                                    'shipping'             => 'bg-primary text-dark',
                                    'delivered'            => 'bg-success',
                                    'completed'            => 'bg-success',
                                    'cancelled'            => 'bg-danger',
                                ];

                                // Bộ lọc trạng thái thanh toán
                                $paymentStatusLabels = [
                                    'unpaid'           => 'Chưa thanh toán',
                                    'waiting_transfer' => 'Chờ chuyển khoản',
                                    'paid'             => 'Đã thanh toán',
                                ];

                                $paymentStatusColors = [
                                    'unpaid'           => 'bg-warning text-dark',
                                    'waiting_transfer' => 'bg-info text-dark',
                                    'paid'             => 'bg-success',
                                ];

                                // Bộ lọc phương thức thanh toán
                                $paymentMethodLabels = [
                                    'banking' => 'Chuyển khoản',
                                    'cod'     => 'Thanh toán khi nhận hàng',
                                ];
                            @endphp

                            <div class="col-md-6  d-flex gap-1">
                                <label class="form-label fw-semibold text-muted mb-1">Phương thức thanh toán  :</label>
                                <div>
                                    <span class="badge bg-light text-dark fs-6">
                                        {{ $paymentMethodLabels[$order->payment_method] ?? 'Khác' }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6  d-flex gap-1">
                                <label class="form-label fw-semibold text-muted mb-1">Trạng thái đơn hàng  :</label>
                                <div>
                                    <span class="badge fs-6 {{ $statusColors[$order->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6  d-flex gap-1">
                                <label class="form-label fw-semibold text-muted mb-1">Trạng thái thanh toán  :</label>
                                <div>
                                    <span class="badge fs-6 {{ $paymentStatusColors[$order->payment_status] ?? 'bg-secondary' }}">
                                        {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


            <!-- Order Items -->
            <div class="card border shadow-sm">
                <div class="card-header bg-light py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fas fa-box-open me-2 text-success"></i>
                        Sản phẩm trong đơn hàng
                    </h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Sản phẩm</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end pe-4">Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($order->orderDetails as $item)
                                    @php
                                        $itemPrice = $item->product->price;
                                        $itemTotal = $itemPrice * $item->quantity;
                                    @endphp

                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold text-dark">
                                                {{ $item->product->product_name ?? 'SP #' . $item->product_id }}
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="badge bg-secondary fs-6">{{ $item->quantity }}</span>
                                        </td>

                                        <td class="text-end">
                                            <div class="text-muted">{{ number_format($itemPrice) }} đ</div>
                                        </td>

                                        <td class="text-end pe-4">
                                            <div class="fw-semibold text-dark">{{ number_format($itemTotal) }} đ</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">

            <div class="card border shadow-sm">

                <div class="card-header bg-light py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fas fa-receipt me-2 text-success"></i>
                        Tổng thanh toán
                    </h5>
                </div>

                <div class="card-body">


                    @php
                        $total = $order->orderDetails->sum(function ($item) {
                            return $item->quantity * $item->product->price;
                        });
                    @endphp

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Tạm tính:</span>
                        <span class="fw-semibold">{{ number_format($total) }} đ</span>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Tổng cộng:</span>
                        <span class="fw-bold fs-5 text-success">{{ number_format($total) }} đ</span>
                    </div>

                    <!-- Order Actions -->
                    <div class="d-grid gap-2">

                        <a href="{{ route('orders.search') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>
                            Quay lại
                        </a>

                        @if($order->status === 'pending')
                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-grid">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-lg fw-bold"
                                        onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                    <i class="fas fa-times me-2"></i>
                                    Hủy đơn hàng
                                </button>
                            </form>
                        @endif

                    </div>

                    <!-- Order Meta -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="text-muted small">

                            <div class="d-flex justify-content-between mb-1">
                                <span>Ngày đặt hàng:</span>
                                <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span>Mã đơn hàng:</span>
                                <span class="fw-semibold">#{{ $order->id }}</span>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>


<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection