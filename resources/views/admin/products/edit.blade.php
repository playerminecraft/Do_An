@extends('admin.layouts.admin')

@section('title')
    <title>Chỉnh sửa sản phẩm</title>
@endsection

@section('content')
<main class="app-main">

    @include('admin.partials.content-header', [
        'name' => 'Quản lý sản phẩm',
        'key'  => 'Chỉnh sửa sản phẩm'
    ])

    <div class="app-content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fa fa-edit me-2"></i>Chỉnh sửa sản phẩm</h5>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('products.update', ['id' => $product->id]) }}" 
                                  method="POST" 
                                  class="row g-3"
                                  enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Tên sản phẩm -->
                                <div class="col-12 mb-3">
                                    <label for="product_name" class="form-label fw-semibold">Tên sản phẩm</label>
                                    <input type="text" class="form-control" id="product_name" name="product_name"
                                           value="{{ old('product_name', $product->product_name) }}" required>
                                </div>

                                <!-- Mô tả -->
                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label fw-semibold">Mô tả sản phẩm</label>
                                    <textarea class="form-control" id="description" name="description" rows="4"
                                              placeholder="Mô tả sản phẩm...">{{ old('description', $product->description) }}</textarea>
                                </div>

                                <!-- Quy cách -->
                                <div class="col-md-4 mb-3">
                                    <label for="specification" class="form-label fw-semibold">Quy cách</label>
                                    <input type="text" class="form-control" id="specification" name="specification"
                                           value="{{ old('specification', $product->specification) }}">
                                </div>

                                <!-- Xuất xứ -->
                                <div class="col-md-4 mb-3">
                                    <label for="origin" class="form-label fw-semibold">Xuất xứ</label>
                                    <input type="text" class="form-control" id="origin" name="origin"
                                           value="{{ old('origin', $product->origin) }}">
                                </div>


                                <!-- Nhà cung cấp -->
                                <div class="col-md-4 mb-3">
                                    <label for="supplier" class="form-label fw-semibold">Nhà cung cấp</label>
                                    <select name="supplier_id" id="supplier_id" class="form-select">
                                        <option value="{{ $product->supplier?->id }}" selected>
                                            {{ $product->supplier?->supplier_name ?? 'Chọn nhà cung cấp' }}
                                        </option>
                                        {!! $SupplierOptioms !!}
                                    </select>


                                </div>

                                <!-- Danh mục -->
                                <div class="col-md-4 mb-3">
                                    <label for="category_id" class="form-label fw-semibold">Danh mục</label>
                                    <select name="category_id" id="category_id" class="form-select" required>
                                        <option value="{{ $product->category?->id }}" selected>
                                            {{ $product->category?->name ?? 'Chọn danh mục' }}
                                        </option>
                                        {!! $CategoryOptions !!}
                                    </select>
                                </div>

                                <!-- Đơn vị -->
                                <div class="col-md-4 mb-3">
                                    <label for="unit_id" class="form-label fw-semibold">Đơn vị</label>
                                    <select name="unit_id" id="unit_id" class="form-select" required>
                                        <option value="{{ $product->unit?->id }}" selected>
                                            {{ $product->unit?->unit_name ?? 'Chọn đơn vị' }}
                                        </option>
                                        {!! $UnitOptions !!}
                                    </select>
                                </div>


                                <!-- Giá -->
                                <div class="col-md-4 mb-3">
                                    <label for="price" class="form-label fw-semibold">Giá tham khảo (VNĐ)</label>
                                    <input type="number" class="form-control" id="price" name="price"
                                           value="{{ old('price', $product->price) }}" min="0" step="1000">
                                </div>

                                <!-- Ảnh sản phẩm -->
                                <div class="col-md-6 mb-3">
                                    <label for="image_url" class="form-label fw-semibold">Ảnh sản phẩm</label>
                                    <input type="file" class="form-control" id="image_url" name="image_url">
                                    @if($product->image_url)
                                        <div class="mt-2">
                                            <img src="{{ asset($product->image_url) }}" 
                                                 class="img-thumbnail" 
                                                 style="max-height: 120px;" 
                                                 alt="Ảnh sản phẩm">
                                        </div>
                                    @endif
                                </div>

                                <!-- Hạn sử dụng -->
                                <div class="col-md-6 mb-3">
                                    <label for="expiry_period" class="form-label fw-semibold">Hạn sử dụng (tháng)</label>
                                    <input type="number" class="form-control" id="expiry_period" name="expiry_period"
                                           min="1" value="{{ old('expiry_period', $product->expiry_period) }}">
                                </div>

                                <!-- Trạng thái -->
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label fw-semibold">Trạng thái</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="hidden" {{ $product->status === 'hidden' ? 'selected' : '' }}>Ẩn</option>
                                        <option value="visible" {{ $product->status === 'visible' ? 'selected' : '' }}>Hiển thị</option>
                                    </select>
                                </div>

                                <!-- Submit -->
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-2"></i>Lưu thay đổi
                                    </button>
                                    <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Hủy</a>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
@endsection
