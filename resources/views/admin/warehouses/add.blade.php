<!-- resources/views/admin/warehouses/create.blade.php -->

@extends('admin.layouts.admin')

@section('title')
    <title>Thêm kho mới</title>
@endsection

@section('content')
<main class="app-main">

    <!--begin::App Content Header-->
    @include('admin.partials.content-header', [
        'name' => 'Quản lý kho',
        'key'  => 'Thêm kho mới'
    ])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!--begin::Card-->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fa fa-plus-circle me-2"></i>Thêm kho mới</h5>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('warehouses.store') }}" method="POST" class="row g-3">
                                @csrf

                                <!-- Tên kho -->
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">Tên kho</label>
                                    <input type="text" class="form-control" id="warehouse-name" name="name"
                                        placeholder="Nhập tên kho..." required>
                                </div>

                                <!-- Loại kho -->
                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label fw-semibold">Loại kho</label>
                                    <select name="category_id" class="form-select" required>
                                        <option disabled selected>-- Chọn loại kho --</option>
                                        {!! $CategoryOptions !!}
                                    </select>
                                </div>

                                <!-- Trạng thái -->
                                <div class="col-md-6 mb-3">
                                    <label for="status_id" class="form-label fw-semibold">Trạng thái</label>
                                    <select name="status_id" class="form-select" required>
                                        <option disabled selected>-- Chọn trạng thái --</option>
                                        {!! $StatusOptions !!}
                                    </select>
                                </div>

                                <!-- Địa chỉ -->
                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label fw-semibold">Địa chỉ</label>
                                    <input type="text" class="form-control" id="warehouse-address" name="address"
                                        placeholder="Nhập địa chỉ kho...">
                                </div>

                                <!-- Ghi chú -->
                                <div class="col-12 mb-3">
                                    <label for="note" class="form-label fw-semibold">Ghi chú</label>
                                    <textarea name="note" id="warehouse-note" class="form-control" rows="3"></textarea>
                                </div>

                                <!-- Kích thước -->
                                <div class="col-md-6 mb-3">
                                    <label for="size" class="form-label fw-semibold">Kích thước (m²)</label>
                                    <input type="number" step="0.01" class="form-control" id="warehouse-size" name="size"
                                        placeholder="Nhập diện tích kho...">
                                </div>

                                <!-- Submit -->
                                <div class="col-12 text-end mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-2"></i>Lưu kho
                                    </button>
                                    <a href="{{ route('warehouses.index') }}" class="btn btn-secondary ms-2">Hủy</a>
                                </div>

                            </form>
                        </div>
                    </div>
                    <!--end::Card-->

                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>
@endsection
