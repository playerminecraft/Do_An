@extends('admin.layouts.admin')

@section('title')
    <title>Thêm nhà cung cấp mới</title>
@endsection

@section('content')
<main class="app-main">
    <!-- Content Header -->
    @include('admin.partials.content-header', ['name' => 'Quản lý nhà cung cấp', 'key' => 'Thêm nhà cung cấp mới'])

    <!-- Main Content -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Card Form -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Thông tin nhà cung cấp</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('suppliers.store') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="supplier_name" class="form-label">Tên nhà cung cấp <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="supplier_name" name="supplier_name" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contact_name" class="form-label">Người liên hệ</label>
                                        <input type="text" class="form-control" id="contact_name" name="contact_name">
                                    </div>

                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Số điện thoại</label>
                                        <input type="text" class="form-control" id="phone" name="phone">
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email">
                                    </div>

                                    <div class="col-12">
                                        <label for="address" class="form-label">Địa chỉ</label>
                                        <input type="text" class="form-control" id="address" name="address">
                                    </div>

                                    <div class="col-12">
                                        <label for="description" class="form-label">Ghi chú</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-save"></i> Lưu
                                    </button>
                                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary ms-2">Hủy</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End Card Form -->
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
