@extends('pages.layouts.page')

@section('content')
<div class="container my-5">
    <div class="row">

        <!-- Sidebar lọc - Chiều cao full -->
        <!-- Sidebar lọc - Chiều cao full -->
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-success text-white py-2">
                <h6 class="mb-0 fw-bold small">Bộ lọc sản phẩm</h6>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('products.filter') }}" method="GET"class="h-100 d-flex flex-column">

                    <!-- Lọc theo khoảng giá -->
                    <div class="mb-3">
                        <h6 class="fw-bold mb-2 small">Khoảng giá</h6>
                        <div class="row g-1">
                            <div class="col-6">
                                <input type="number" name="price_min" class="form-control form-control-sm" placeholder="Từ" value="{{ request('price_min') }}">
                            </div>
                            <div class="col-6">
                                <input type="number" name="price_max" class="form-control form-control-sm" placeholder="Đến" value="{{ request('price_max') }}">
                            </div>
                        </div>
                    </div>


                    <!-- Lọc theo danh mục -->
                    <div class="mb-3">
                        <h6 class="fw-bold mb-2 small">Danh mục</h6>
                        <div class="overflow-auto" style="max-height: 200px;">
                            @php
                                $selectedCategories = array_map('intval', array_filter(request()->get('categories', [])));
                                $selectedSuppliers  = array_map('intval', array_filter(request()->get('suppliers', [])));
                                @endphp

                                @foreach($categories as $category)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                            id="category-{{ $category->id }}"
                                            {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="category-{{ $category->id }}">
                                            {{ $category->name }}
                                        </label>
                                    </div>
                                @endforeach


                        </div>
                    </div>

                    <!-- Lọc theo nhà cung cấp -->
                    <div class="mb-3">
                        <h6 class="fw-bold mb-2 small">Nhà cung cấp</h6>
                        <div class="overflow-auto" style="max-height: 200px;">
                            @foreach($suppliers as $supplier)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="suppliers[]" value="{{ $supplier->id }}" 
                                        id="supplier-{{ $supplier->id }}"
                                        {{ in_array($supplier->id, $selectedSuppliers) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="supplier-{{ $supplier->id }}">
                                        {{ $supplier->supplier_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Nút tìm kiếm ngay dưới nhà cung cấp -->
                    <div class="d-grid gap-1">
                        <button type="submit" class="btn btn-success btn-sm py-1">
                            Áp dụng bộ lọc
                        </button>
                        <a href="{{ request()->url() }}" class="btn btn-outline-secondary btn-sm py-1">
                            Xóa bộ lọc
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>


        <!-- Grid sản phẩm -->
        <div class="col-lg-9">
            <!-- Header với sắp xếp -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0 fw-bold text-dark text-start">
                                Sản phẩm 
                                <span class="badge bg-success ms-2">{{ $products->total() }}</span>
                            </h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <form action="{{ route('products.filter') }}" method="GET" class="d-inline-block">
                                <!-- Giữ lại các filter đã chọn -->
                                @foreach(request()->except('sort') as $key => $value)
                                    @if(is_array($value))
                                        @foreach($value as $v)
                                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach

                                <div class="input-group input-group-sm" style="width: 200px;">
                                    <select name="sort" class="form-select" onchange="this.form.submit()">
                                        <option value="">Sắp xếp theo</option>
                                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid sản phẩm 3 cột -->
            @if($products->count() > 0)
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach($products as $product)
                        @if($product->status !== 'visible')
                            @continue
                        @endif

                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <a href="{{ route('pages.products.show', $product->id) }}" class="text-decoration-none text-dark">
                                    <div class="position-relative overflow-hidden bg-light rounded-top">
                                        <div class="ratio ratio-1x1">
                                            <img src="{{ asset($product->image_url) }}"
                                                class="card-img-top p-3 object-fit-contain"
                                                alt="{{ $product->product_name }}">
                                        </div>
                                    </div>

                                    <div class="card-body text-center d-flex flex-column p-3">
                                        <h6 class="card-title mb-2 fw-bold">
                                            {{ Str::limit($product->product_name, 50) }}
                                        </h6>
                                        
                                        <div class="mb-2">
                                            <div class="fw-bold fs-6 text-success">
                                                {{ number_format($product->price) }} đ / {{ $product->unit->symbol ?? '' }}
                                            </div>
                                        </div>

                                        <div class="mt-auto">
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="price" value="{{ $product->price }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-success w-100 btn-sm">
                                                    Thêm vào giỏ
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <div class="d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Không tìm thấy sản phẩm nào</h5>
                            <p class="text-muted mb-4">Hãy thử điều chỉnh bộ lọc để tìm thấy sản phẩm phù hợp</p>
                            <a href="{{ request()->url() }}" class="btn btn-success">
                                Xóa bộ lọc
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection