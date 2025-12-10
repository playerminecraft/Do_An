@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-2">Quản lý đơn hàng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="">Bảng điều khiển</a></li>
                    <li class="breadcrumb-item active">Đơn hàng</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Form lọc tìm kiếm -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('orders.index') }}" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small text-muted mb-1">Tìm kiếm</label>
                                <input 
                                    class="form-control form-control-sm"
                                    type="text" 
                                    inputmode="numeric" 
                                    pattern="[0-9]*" 
                                    class="form-control"
                                    name="keyword"
                                    value="{{ request('keyword') }}" 
                                    placeholder="SĐT">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold small text-muted mb-1">Trạng thái đơn hàng</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Tất cả trạng thái</option>
                                <option value="waiting_confirmation" {{ request('status') == 'waiting_confirmation' ? 'selected' : '' }}>
                                    Chờ xác nhận
                                </option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                    Đã xác nhận
                                </option>
                                <option value="shipping" {{ request('status') == 'shipping' ? 'selected' : '' }}>
                                    Đang giao hàng
                                </option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                    Đã giao hàng
                                </option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                    Hoàn tất
                                </option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                    Hủy
                                </option>
                            </select>
                        </div>


                        <div class="col-md-2">
                            <label class="form-label fw-semibold small text-muted mb-1">Từ ngày</label>
                            <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold small text-muted mb-1">Đến ngày</label>
                            <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold small text-muted mb-1 invisible">Thao tác</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                                    <i class="fas fa-search me-1"></i>Lọc
                                </button>
                                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-refresh me-1"></i>Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng đơn hàng -->
    <div class="row">
        <div class="col-12">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Số điện thoại</th>
                        <th>Ngày đặt</th>
                        <th>Phương thức thanh toán</th>
                        <th>Trạng thái thanh toán</th> <!-- thêm cột mới -->
                        <th>Trạng thái đơn hàng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $index => $order)
                        <tr>
                            <th scope="row">{{ $orders->firstItem() + $index }}</th>
                            <td><strong class="text-primary">DH{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</strong></td>
                            <td class="text-start">
                                <div class="fw-bold">{{ $order->contact_name ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $order->email }}</small>
                            </td>
                            <td>{{ $order->phone ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                            
                            <!-- Phương thức thanh toán -->
                            <td>
                                @php
                                    $paymentLabels = [
                                        'banking' => 'Chuyển khoản',
                                        'cod'     => 'Thanh toán khi nhận hàng',
                                    ];
                                    $payment = $paymentLabels[$order->payment_method] ?? ucfirst($order->payment_method);
                                @endphp
                                <span class="badge bg-light text-dark">
                                    {{ $payment }}
                                </span>
                            </td>

                            <!-- Trạng thái thanh toán -->
                            <td>
                                @php
                                    $paymentStatusColors = [
                                        'unpaid'           => 'bg-warning',
                                        'waiting_transfer' => 'bg-info',
                                        'paid'             => 'bg-success',
                                        'refunded'         => 'bg-secondary',
                                    ];

                                    $paymentStatusLabels = [
                                        'unpaid'           => 'Chưa thanh toán',
                                        'waiting_transfer' => 'Chờ chuyển khoản',
                                        'paid'             => 'Đã thanh toán',
                                    ];

                                    $payColor = $paymentStatusColors[$order->payment_status] ?? 'bg-secondary';
                                    $payLabel = $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status);
                                @endphp

                                <span class="badge {{ $payColor }}">
                                    {{ $payLabel }}
                                </span>
                            </td>

                            <!-- Trạng thái đơn hàng -->
                            <td>
                                @php
                                    $statusColors = [
                                        'waiting_confirmation' => 'bg-warning',
                                        'confirmed'            => 'bg-primary',
                                        'shipping'             => 'bg-info',
                                        'delivered'            => 'bg-success',
                                        'completed'            => 'bg-success',
                                        'cancelled'            => 'bg-danger',
                                    ];

                                    $statusLabels = [
                                        'waiting_confirmation' => 'Chờ xác nhận',
                                        'confirmed'            => 'Đã xác nhận',
                                        'shipping'             => 'Đang giao hàng',
                                        'delivered'            => 'Đã giao hàng',
                                        'completed'            => 'Hoàn tất',
                                        'cancelled'            => 'Đã hủy',
                                    ];

                                    $color = $statusColors[$order->status] ?? 'bg-secondary';
                                    $label = $statusLabels[$order->status] ?? ucfirst($order->status);
                                @endphp

                                <span class="badge {{ $color }}">
                                    {{ $label }}
                                </span>
                            </td>

                            <!-- Thao tác -->
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('orders.details', $order->id) }}" class="btn btn-sm btn-primary">Chi tiết</a>
                                    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-sm btn-success">Cập nhật</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <p class="mb-0">Không có đơn hàng nào</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>



    <div class="row mt-3">
        <div class="col-12 d-flex justify-content-end">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
