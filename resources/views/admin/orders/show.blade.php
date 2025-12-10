@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-2">Chi tiết đơn hàng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('orders.index') }}">Đơn hàng</a>
                    </li>
                    <li class="breadcrumb-item active">
                        DH{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Success message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Order Info -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            MÃ ĐƠN: DH{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}
        </div>

        <div class="card-body">

            <div class="row g-4">

                <!-- Customer Info -->
                <div class="col-lg-6">
                    <h5 class="fw-bold mb-3"><i class="fas fa-user me-2"></i>Thông tin khách hàng</h5>

                    <ul class="list-group">
                        <li class="list-group-item">
                            <strong>Khách hàng:</strong>
                            <span class="float-end">{{ $order->contact_name ?? '---' }}</span>
                        </li>
                        <li class="list-group-item">
                            <strong>Email:</strong>
                            <span class="float-end">{{ $order->email }}</span>
                        </li>
                        <li class="list-group-item">
                            <strong>Số điện thoại:</strong>
                            <span class="float-end">{{ $order->phone }}</span>
                        </li>
                        <li class="list-group-item">
                            <strong>Địa chỉ:</strong>
                            <span class="float-end">{{ $order->address }}</span>
                        </li>
                    </ul>
                </div>

<!-- Order Info -->
<div class="col-lg-6">
    <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>Thông tin đơn hàng</h5>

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

    <ul class="list-group">
        <li class="list-group-item">
            <strong>Ngày đặt:</strong>
            <span class="float-end">{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i') }}</span>
        </li>

        <li class="list-group-item">
            <strong>Khách hàng:</strong>
            <span class="float-end">
                {{ $order->contact_name ?? 'N/A' }} - {{ $order->email ?? 'N/A' }} - {{ $order->phone ?? 'N/A' }}
            </span>
        </li>

        <li class="list-group-item">
            <strong>Phương thức thanh toán:</strong>
            <span class="float-end">
                <span class="badge bg-light text-dark">
                    {{ $paymentMethodLabels[$order->payment_method] ?? 'Khác' }}
                </span>
            </span>
        </li>

        <li class="list-group-item">
            <strong>Trạng thái đơn hàng:</strong>
            <span class="float-end">
                <span class="badge {{ $statusColors[$order->status] ?? 'bg-secondary' }}">
                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                </span>
            </span>
        </li>

        <li class="list-group-item">
            <strong>Trạng thái thanh toán:</strong>
            <span class="float-end">
                <span class="badge {{ $paymentStatusColors[$order->payment_status] ?? 'bg-secondary' }}">
                    {{ $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status) }}
                </span>
            </span>
        </li>

        <li class="list-group-item">
            <strong>Ghi chú:</strong>
            <span class="float-end">{{ $order->note ?? '---' }}</span>
        </li>
    </ul>
</div>


            </div>
        </div>
    </div>


<!-- Products -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-secondary text-white fw-bold">
        Sản phẩm trong đơn
    </div>
    <div class="card-body p-0">

        <table class="table table-bordered table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr class="text-center">
                    <th>#</th>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>

            <tbody>
                @php 
                    $total = 0; 
                @endphp

                @foreach($order->orderDetails as $i => $item)

                    @php
                        $price = $item->product->price;                  // giá sản phẩm
                        $lineTotal = $price * $item->quantity;          // thành tiền
                        $total += $lineTotal;                           // cộng dồn tổng đơn
                    @endphp

                    <tr class="text-center">
                        <td>{{ $i + 1 }}</td>

                        <td class="text-start">
                            <strong>{{ $item->product->product_name }}</strong>
                            <br>
                            <small class="text-muted">Mã: {{ $item->product->id }}</small>
                        </td>

                        <td>{{ number_format($price, 0, ',', '.') }}₫</td>

                        <td>{{ $item->quantity }}</td>

                        <td class="fw-bold text-primary">{{ number_format($lineTotal, 0, ',', '.') }}₫</td>
                    </tr>
                @endforeach

                @if($order->orderDetails->count() === 0)
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">
                            Không có sản phẩm nào
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Total -->
    <div class="card-footer text-end fw-bold fs-5">
        Tổng cộng: 
        <span class="text-danger">{{ number_format($total, 0, ',', '.') }}₫</span>
    </div>
</div>



    <!-- Action Buttons -->
    <div class="d-flex justify-content-between">

        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

</div>
@endsection
