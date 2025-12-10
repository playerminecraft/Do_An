@extends('pages.layouts.page')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="mb-4">
        <h1 class="h4 fw-bold text-dark">Tra cứu đơn hàng</h1>
    </div>

            <div class="card shadow-sm border-0 mb-4 overflow-hidden" style="border-radius: 16px; border-left: 5px solid #2ecc71; background: linear-gradient(to right, #f8fff9, #ffffff);">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success bg-gradient p-3 rounded-circle shadow-sm me-3" style="width: 56px; height: 56px;">
                            <i class="fas fa-shipping-fast text-white fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: #2c3e50;">Theo dõi đơn hàng</h5>
                            <p class="text-muted small mb-0 text-start">Nhập mã đơn hàng để xem chi tiết vận chuyển</p>
                        </div>
                    </div>

                    <form action="{{ route('orders.lookup') }}" method="GET" class="mt-4">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold text-start" style="color: #34495e; font-size: 0.95rem;">
                                    <i class="fas fa-envelope me-1 text-success"></i>
                                    Mã đơn hàng trong email xác nhận:
                                </label>
                                <div class="input-group input-group-lg shadow-sm" style="border-radius: 12px;">
                                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;">
                                        <i class="fas fa-hashtag text-success"></i>
                                    </span>
                                    <input 
                                        type="text" 
                                        name="order_code" 
                                        class="form-control border-start-0 ps-0" 
                                        placeholder="Nhập mã đơn hàng tại đây"
                                        style="border-radius: 0 12px 12px 0;"
                                        required
                                    >
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm" 
                                        style="border-radius: 12px; padding: 12px; background: linear-gradient(135deg, #2ecc71, #27ae60); border: none;">
                                    <i class="fas fa-search me-2"></i> Kiểm tra
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if(request()->filled('order_code'))
                @if($orders->count())
                    <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 16px; border-left: 5px solid #27ae60;">
                        <div class="card-header py-3" style="background: linear-gradient(135deg, #27ae60, #219653); border: none;">
                            <div class="d-flex align-items-center">
                                <div class="bg-white rounded-circle p-2 me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-box-open text-success fs-5"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0 text-white">Đơn hàng của bạn</h5>
                                    <small class="text-white opacity-75">Tìm thấy {{ $orders->count() }} kết quả</small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group list-group-flush">
                            @foreach($orders as $order)
                                @php
                                    $total = $order->orderDetails->sum(function ($item) {
                                        return $item->quantity * $item->product->price;
                                    });
                                    $totalItems = $order->orderDetails->sum('quantity');
                                @endphp

                                <div class="list-group-item p-4" style="border-bottom: 1px solid #e9f7ef;">
                                    <div class="row align-items-center">
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <div>
                                                <span class="fw-bold d-block" style="color: #2c3e50; font-size: 1.1rem;">#{{ $order->id }}</span>
                                                <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 mb-3 mb-md-0">
                                            <div class="bg-light rounded-pill px-3 py-1 d-inline-block" style="background-color: #e9f7ef !important;">
                                                <i class="fas fa-cube me-1 text-success"></i>
                                                <span class="fw-semibold">{{ $totalItems }} SP</span>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <span class="fw-bold" style="color: #2c3e50; font-size: 1.05rem;">
                                                {{ number_format($total) }}₫
                                            </span>
                                        </div>
                                        <div class="col-md-2 text-md-end">
                                            <a href="{{ route('orders.show', $order->id) }}" 
                                            class="btn btn-sm px-3 py-2" 
                                            style="background: linear-gradient(135deg, #2ecc71, #27ae60); color: white; border-radius: 8px; border: none;">
                                                <i class="fas fa-eye me-1"></i> Chi tiết
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                
                @endif
            @endif


</div>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
