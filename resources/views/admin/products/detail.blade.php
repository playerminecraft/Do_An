@extends('admin.layouts.admin')

@section('title')
    <title>Chi tiết sản phẩm</title>
@endsection

@section('content')
<main class="app-main">

    @include('admin.partials.content-header', [
        'name' => 'Quản lý sản phẩm', 
        'key'  => 'Chi tiết sản phẩm'
    ])

    <div class="app-content">
        <div class="container-fluid">

            <div class="mb-4">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i> Trở về
                </a>
            </div>

            <div class="card shadow-sm border-0 mx-auto" style="max-width: 900px;">
                
                @if($product->image_url)
                    <img src="{{ asset($product->image_url) }}" 
                         class="card-img-top rounded-top img-fluid" alt="Image">
                @endif

                <div class="card-body">

                    <div class="mb-3 text-muted small d-flex flex-wrap gap-3 align-items-center">
                        @if($product->category)
                            <span><i class="bi bi-bookmark"></i> {{ $product->category->name }}</span>
                        @endif

                        <span><i class="bi bi-image"></i> {{ $product->image_url }}</span>

                        @if($product->unit)
                            <span><i class="bi bi-box-seam"></i> {{ $product->unit->unit_name }}</span>
                        @endif

                        @if($product->supplier)
                            <span><i class="bi bi-truck"></i> {{ $product->supplier->supplier_name }}</span>
                        @endif

                        <span><i class="bi bi-hourglass-split"></i> 
                            Hạn sử dụng: {{ $product->expiry_period ?? 'Không xác định' }} tháng
                        </span>

                        @if($product->price)
                            <span><i class="bi bi-currency-dollar"></i> 
                                Giá tham khảo: {{ number_format($product->price, 0, ',', '.') }} VNĐ
                            </span>
                        @endif

                        @if($product->specification)
                            <span><i class="bi bi-list-check"></i> {{ $product->specification }}</span>
                        @endif

                        @if($product->origin)
                            <span><i class="bi bi-geo-alt"></i> {{ $product->origin }}</span>
                        @endif
                    </div>

                    <h2 class="fw-bold mb-4">{{ $product->product_name }}</h2>

                    <div class="product-description mb-4">
                        {!! $product->description ?? 'Chưa có mô tả sản phẩm' !!}
                    </div>

                    <div class="mb-3">
                        <span class="badge {{ $product->status === 'visible' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </div>

                    <div class="d-flex gap-2">
                        @if ($product->status === 'hidden')
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="btn btn-success btn-sm">
                               <i class="bi bi-eye me-1"></i> Hiển thị
                            </a>
                        @elseif ($product->status === 'visible')
                            <a href="{{ route('products.hide', $product->id) }}" 
                               class="btn btn-warning btn-sm">
                               <i class="bi bi-eye-slash me-1"></i> Ẩn sản phẩm
                            </a>
                        @endif

                        <a href="{{ route('products.edit', $product->id) }}" 
                           class="btn btn-primary btn-sm">
                           <i class="bi bi-pencil-square me-1"></i> Chỉnh sửa
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
@endsection
