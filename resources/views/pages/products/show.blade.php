@extends('pages.layouts.page')

@section('content')
<div class="container py-4">

    <!-- HEADER -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-decoration-none text-muted">Trang chủ</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('direct.store') }}" class="text-decoration-none text-muted">Sản phẩm</a>
                    </li>
                    <li class="breadcrumb-item active text-dark">{{ $product->product_name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">

        <!-- MAIN CONTENT -->
        <div class="col-lg-12">
            <div class="row align-items-start">

                <!-- PRODUCT IMAGE - BÊN TRÁI -->
                <div class="col-md-6 mb-4">
                    <div class="bg-light rounded p-4 text-center h-100">
                        <img src="{{ asset($product->image_url) }}" 
                             alt="{{ $product->name }}" 
                             class="img-fluid rounded" 
                             style="max-height: 400px; width: auto;">
                    </div>
                </div>

                <!-- PRODUCT INFO - BÊN PHẢI -->
                <div class="col-md-6">
                    <div class="ps-lg-4">

                        <!-- THÔNG TIN SẢN PHẨM -->
                        <div class="mb-4">
                            <div class="border rounded p-4 bg-light">

                                <!-- Tên sản phẩm -->
                                <h1 class="h3 fw-bold text-dark mb-4 text-start">{{ $product->product_name }}</h1>

                                <!-- Quy cách -->
                                <div class="mb-3 text-start">
                                    <p class="mb-1 fw-semibold text-dark">Quy cách:</p>
                                    <p class="mb-0 text-muted">{{ $product->specification }}</p>
                                </div>

                                <!-- Giá tham khảo -->
                                <div class="mb-4 text-start">
                                    <p class="mb-1 fw-semibold text-dark">Giá tham khảo:</p>
                                    <p class="h5 fw-bold mb-0" style="color: rgb(25, 135, 84);">
                                        {{ number_format($product->price) }} VNĐ / {{ $product->unit->symbol ?? '' }}
                                    </p>
                                </div>


                                <!-- Thông tin thêm -->
                                <div class="mb-4 text-start">
                                    <p class="mb-2 fw-semibold text-dark">Thông tin thêm:</p>
                                    <div class="text-muted">
                                        @if($product->origin)
                                        <p class="mb-1 text-start">- Xuất xứ: {{ $product->origin }}</p>
                                        @endif
                                        @if($product->supplier)
                                        <p class="mb-0 text-start">- Nhà cung cấp: {{ $product->supplier->supplier_name }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- ACTIONS: 2 nút -->
                                <div class="d-flex gap-3 mt-4 text-start">
                                    <div class="flex-fill">
                                        <!-- Đặt hàng ngay -->
                                    <form action="{{ route('cart.add') }}" method="POST" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="price" value="{{ $product->retail_price_unit }}">
                                        <div class="d-flex mb-2">
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                    onclick="this.parentNode.querySelector('input[type=number]').stepDown()">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" name="quantity" value="1" min="1"
                                                class="form-control  text-center" style="width: 60px;">
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                    onclick="this.parentNode.querySelector('input[type=number]').stepUp()">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>                                   
                                        <button type="submit" class="btn btn-success fw-bold w-20 py-3">
                                            Thêm vào giỏ hàng
                                        </button>
                                    </form>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- DESCRIPTION -->
            @if($product->description)
            <div class="row mt-5">
                <div class="col-12">
                    <div class="border-top pt-4">
                        <h5 class="fw-bold text-dark mb-3 text-start">
                            Mô tả sản phẩm
                        </h5>
                        <div class="text-muted lh-lg bg-light p-4 rounded text-start">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- PRODUCT COMMENT -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="border-top pt-4">
                    <h5 class="fw-bold text-dark mb-4 text-start">Gửi phản hồi cho sản phẩm</h5>

                    <form action="{{ route('product_comments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="row g-3">
                            <div class="col-md-6 text-start">
                                <label class="form-label fw-semibold">Họ và tên</label>
                                <input type="text" name="name" class="form-control" placeholder="Nhập họ tên của bạn" required>
                            </div>

                            <div class="col-md-6 text-start">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn" required>
                            </div>

                            <div class="col-12 text-start">
                                <label class="form-label fw-semibold">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại">
                            </div>

                            <div class="col-12 text-start">
                                <label class="form-label fw-semibold">Nhận xét về sản phẩm</label>
                                <textarea name="detail" class="form-control" rows="4" placeholder="Nhập nhận xét của bạn..." required></textarea>
                            </div>

                            <div class="col-12 text-start">
                                <button type="submit" class="btn btn-success px-4 py-2">Gửi nhận xét</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>


        </div>



    <!-- RELATED PRODUCTS -->
    <div class="col-12">
        @if($relatedProducts && $relatedProducts->count())
        <div class="row mt-5">
            <div class="col-12">
                <div class="border-top pt-4">

                    <h5 class="fw-bold text-center mb-4 text-success">
                        SẢN PHẨM LIÊN QUAN
                    </h5>

                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

                        @foreach($relatedProducts->take(4) as $relatedProduct)
                        <div class="col">
                            <!-- Link đến chi tiết sản phẩm -->
                            <a href="{{ route('pages.products.show', $relatedProduct->id) }}" class="text-decoration-none text-center">
                                <div class="card h-100 border p-3 rounded shadow-sm">

                                    <!-- Hình sản phẩm -->
                                    <div class="position-relative overflow-hidden bg-light mb-3 rounded"
                                        style="background: url({{ asset('assets/images/sell/sell-img-background.png') }}) center/cover no-repeat; padding-top: 100%;">
                                        <img src="{{ asset($relatedProduct->image_url) }}"
                                            class="position-absolute top-0 start-0 w-100 h-100 object-fit-contain p-3"
                                            alt="{{ $relatedProduct->name }}">
                                    </div>

                                    <!-- Tên sản phẩm -->
                                    <h5 class="card-title mb-2 text-success">
                                        {{ $relatedProduct->product_name }}
                                    </h5>

                                    <!-- Giá sản phẩm -->
                                    <div class="mb-3">
                                        <div class="fw-bold fs-6 text-success">
                                            {{ number_format($relatedProduct->price) }} đ / {{ $relatedProduct->unit->symbol ?? '' }}
                                        </div>
                                    </div>

                                    <!-- Nút thêm vào giỏ hàng -->
                                    <form action="{{ route('cart.add') }}" method="POST" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $relatedProduct->id }}">
                                        <input type="hidden" name="price" value="{{ $relatedProduct->retail_price_unit }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill">
                                            Thêm vào giỏ hàng
                                        </button>
                                    </form>

                                </div>
                            </a>
                        </div>
                        @endforeach

                    </div>

                </div>
            </div>
        </div>
        @endif
    </div>

    </div> <!-- END ROW -->

</div> <!-- END CONTAINER -->

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection