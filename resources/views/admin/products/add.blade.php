@extends('admin.layouts.admin')

@section('title')
    <title>Thêm sản phẩm mới</title>
@endsection

@section('content')
<main class="app-main">

    @include('admin.partials.content-header', [
        'name' => 'Quản lý sản phẩm',
        'key'  => 'Thêm sản phẩm mới'
    ])

    <div class="app-content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fa fa-plus-circle me-2"></i>Thêm sản phẩm mới</h5>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('products.store') }}" method="POST" 
                                  class="row g-3" enctype="multipart/form-data">
                                @csrf

                                <!-- Tên sản phẩm -->
                                <div class="col-12 mb-3">
                                    <label for="product_name" class="form-label fw-semibold">Tên sản phẩm</label>
                                    <input type="text" 
                                           class="form-control @error('product_name') is-invalid @enderror" 
                                           id="product_name" name="product_name"
                                           placeholder="Nhập tên sản phẩm..." >
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Mô tả sản phẩm -->
                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label fw-semibold">Mô tả sản phẩm</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4"
                                              placeholder="Mô tả sản phẩm..."></textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Quy cách -->
                                <div class="col-md-4 mb-3">
                                    <label for="specification" class="form-label fw-semibold">Quy cách</label>
                                    <input type="text" 
                                           class="form-control @error('specification') is-invalid @enderror" 
                                           id="specification" name="specification"
                                           placeholder="VD: Bao 50kg">
                                    @error('specification')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Xuất xứ -->
                                <div class="col-md-4 mb-3">
                                    <label for="origin" class="form-label fw-semibold">Xuất xứ</label>
                                    <input type="text" 
                                           class="form-control @error('origin') is-invalid @enderror" 
                                           id="origin" name="origin"
                                           placeholder="VD: Đồng bằng sông Cửu Long">
                                    @error('origin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Nhà cung cấp -->
                                <div class="col-md-4 mb-3">
                                    <label for="supplier" class="form-label fw-semibold">Nhà cung cấp</label>
                                    <select name="supplier_id" id="supplier_id" 
                                        class="form-select" >
                                        <option value="" disabled selected>-- Chọn nhà cung cấp  --</option>
                                        {!! $SupplierOptioms !!}
                                    </select>
                                </div>

                                <!-- Danh mục, Đơn vị -->
                                <div class="col-md-4 mb-3">
                                    <label for="category_id" class="form-label fw-semibold">Danh mục</label>
                                    <select name="category_id" id="category_id" 
                                            class="form-select" >
                                        <option value="" disabled selected>-- Chọn danh mục --</option>
                                        {!! $CategoryOptions !!}
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="unit_id" class="form-label fw-semibold">Đơn vị</label>
                                    <select name="unit_id" id="unit_id" 
                                            class="form-select" >
                                        <option value="" disabled selected>-- Chọn đơn vị --</option>
                                        {!! $UnitOptions !!}
                                    </select>
                                    @error('unit_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Giá sản phẩm -->
                                <div class="col-md-4 mb-3">
                                    <label for="price" class="form-label fw-semibold">Giá tham khảo (VNĐ)</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="price" name="price"
                                           placeholder="Nhập giá sản phẩm..."
                                           min="0" step="1000">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Ảnh sản phẩm -->
                                <div class="col-md-4 mb-3">
                                    <label for="image_url" class="form-label fw-semibold">Ảnh sản phẩm</label>
                                    <input type="file" 
                                           class="form-control @error('image_url') is-invalid @enderror" 
                                           id="image_url" name="image_url">
                                    @error('image_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Hạn sử dụng -->
                                <div class="col-md-4 mb-3">
                                    <label for="expiry_period" class="form-label fw-semibold">Hạn sử dụng (tháng)</label>
                                    <input type="number" 
                                           class="form-control @error('expiry_period') is-invalid @enderror" 
                                           id="expiry_period" name="expiry_period" 
                                           min="1" >
                                    @error('expiry_period')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit -->
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-2"></i>Lưu sản phẩm
                                    </button>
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
