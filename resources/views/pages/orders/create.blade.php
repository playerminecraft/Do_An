@extends('pages.layouts.page')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 fw-bold text-dark mb-2">Yêu Cầu Đặt Hàng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Trang chủ</a></li>
                    <li class="breadcrumb-item active text-muted">Đặt hàng</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- Customer Information -->
        <div class="col-lg-8">
            <div class="card border mb-4">
                <div class="card-header bg-light py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12 text-start">
                                <label class="form-label fw-semibold">Người liên hệ <span class="text-danger">*</span></label>
                                <input type="text" name="contact_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 text-start">
                                <label class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6 text-start">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="customer_email" class="form-control" required>
                            </div>
                            <div class="col-12 text-start">
                                <label class="form-label fw-semibold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                                <textarea name="address" class="form-control" rows="3" required></textarea>
                            </div>
                            
                            <div class="col-12 text-start">
                                <label class="form-label fw-semibold">Ghi chú (tuỳ chọn)</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="Ghi chú thêm về đơn hàng..."></textarea>
                            </div>
                        </div>
                        </div>
                        </div>
                        </div>
                        <!-- Order Summary -->
                        <div class="col-lg-4">
                            <div class="card border">
                                <div class="card-header bg-light py-3">
                                    <h5 class="card-title mb-0 fw-bold text-dark">Đơn hàng của bạn</h5>
                                </div>
                                <div class="card-body">
                                    <h6 class="fw-bold text-dark mb-3">Sản phẩm</h6>

                                    <div class="mb-4">
                                        @if($cart && $cart->items->count())
                                            @foreach($cart->items as $item)
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>{{ $item->product->product_name }} (x{{ $item->quantity }})</span>
                                                    <span>{{ number_format($item->product->price * $item->quantity,0,',','.') }}₫</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-muted">Đơn giá</span>
                                                    <span class="text-muted">{{ number_format($item->product->price,0,',','.') }}₫</span>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted">Giỏ hàng trống</p>
                                        @endif
                                    </div>

                                    <!-- Order Total -->
                                    @php
                                        $total = $cart ? $cart->items->sum(function($item) {
                                            return $item->product->price * $item->quantity;
                                        }) : 0;
                                    @endphp

                                    <div class="border-top pt-3">
                                        <!-- Payment Method -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold mb-2">Phương thức thanh toán</label>

                                            <div class="border rounded p-3 d-flex align-items-center mb-2">
                                                <input class="form-check-input me-2" type="radio" name="payment_method" id="cod" value="cod" checked>
                                                <label class="form-check-label" for="cod">Thanh toán khi nhận hàng (COD)</label>
                                            </div>

                                            <div class="border rounded p-3 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="radio" name="payment_method" id="banking" value="banking" checked>
                                                <label class="form-check-label" for="cod">Thanh toán trả trước</label>
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="fw-bold">Tổng cộng:</span>
                                            <span class="fw-bold text-success">{{ number_format($total,0,',','.') }}₫</span>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            Tổng tiền sẽ được tính lại theo số lượng thực tế
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="submit" class="btn btn-success w-100 fw-bold py-2 mt-3">
                                        Gửi yêu cầu đặt hàng
                                    </button>

                                    <!-- My Orders -->
                                    <div class="mt-3 pt-3 border-top">
                                        <a href="{{ route('orders.search') }}" class="btn btn-outline-primary w-100 py-2">
                                            Đơn hàng của tôi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </form>
        </div>
</div>
@endsection