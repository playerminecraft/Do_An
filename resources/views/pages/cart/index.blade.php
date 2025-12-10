@extends('pages.layouts.page')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 fw-bold text-dark mb-2">Giỏ Hàng</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Trang chủ</a></li>
                    <li class="breadcrumb-item active text-muted">Giỏ hàng</li>
                </ol>
            </nav>
        </div>
    </div>

    @if($cart && $cart->items->count())
        <!-- Cart Items -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card border">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            Sản phẩm trong giỏ hàng
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @foreach($cart->items as $item)
                            <div class="border-bottom p-3">
                                <div class="row align-items-center">
                                    <!-- Product Image -->
                                    <div class="col-md-2 col-3">
                                        <div class="bg-light rounded p-2 text-center">
                                            <i class="fas fa-box fa-lg text-muted"></i>
                                        </div>
                                    </div>
                                    
                                    <!-- Product Info -->
                                    <div class="col-md-5 col-4">
                                        <h6 class="fw-bold text-dark mb-1">{{ $item->product->product_name }}</h6>
                                        <p class="text-muted small mb-2">Mã SP: {{ $item->product->id }}</p>
                                        <div class="d-flex align-items-center">
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center">
                                                @csrf
                                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                                        onclick="this.parentNode.querySelector('input[type=number]').stepDown()">
                                                    <i class="fas fa-minus"></i>
                                                </button>

                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                                    class="form-control mx-2 text-center" style="width: 60px;">

                                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                                        onclick="this.parentNode.querySelector('input[type=number]').stepUp()">
                                                    <i class="fas fa-plus"></i>
                                                </button>

                                                <button type="submit" class="btn btn-success btn-sm ms-2">Cập nhật</button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Price -->
                                    <div class="col-md-3 col-3 text-center">
                                        <div class="small text-muted">
                                           Đơn giá: {{ number_format($item->product->price) }} đ
                                        </div>

                                        <div class="text-success fw-bold">
                                            Thành tiền: {{ number_format($item->product->price * $item->quantity) }} đ
                                        </div>
                                    </div>
                                    
                                    <!-- Remove Button -->
                                    <div class="col-md-2 col-2 text-end">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card border">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            Tổng thanh toán
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $subtotal = $cart->items->sum(function($item) { 
                                $itemPrice = $item->product->price;
                                return $itemPrice * $item->quantity;
                            });
                        @endphp
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tạm tính:</span>
                            <span class="fw-semibold">{{ number_format($subtotal) }} đ</span>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Tổng cộng:</span>
                            <span class="fw-bold text-success">
                                {{ number_format($subtotal) }} đ
                            </span>
                        </div>


                        
                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('orders.create') }}" class="btn btn-success fw-bold py-2">
                                Thanh toán ngay
                            </a>
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary py-2">
                                Tiếp tục mua sắm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Orders Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            Đơn hàng của tôi
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Quản lý và theo dõi các đơn hàng của bạn</p>
                        <a href="{{ route('orders.search') }}" class="btn btn-outline-primary">
                            Xem đơn hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Empty Cart -->
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card border">
                    <div class="card-body py-4">
                        <div class="text-muted mb-3">
                            <i class="fas fa-shopping-cart fa-3x"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Giỏ hàng trống</h4>
                        <p class="text-muted mb-3">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                        <a href="{{ url('/') }}" class="btn btn-success fw-bold py-2 px-4">
                            Mua sắm ngay
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Orders Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border">
                    <div class="card-header bg-light py-3">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            Đơn hàng của tôi
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Quản lý và theo dõi các đơn hàng của bạn</p>
                        <a href="{{ route('orders.search') }}" class="btn btn-outline-primary">
                            Xem đơn hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection