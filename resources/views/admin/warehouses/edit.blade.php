<!-- resources/views/admin/warehouses/edit.blade.php -->

@extends('admin.layouts.admin')

@section('title')
    <title>Chỉnh sửa kho</title>
@endsection

@section('content')
<main class="app-main">

    <!--begin::App Content Header-->
    @include('admin.partials.content-header', [
        'name' => 'Quản lý kho',
        'key'  => 'Chỉnh sửa kho'
    ])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <form action="{{ route('warehouses.update', ['id' => $warehouse->id]) }}" 
                          method="POST" 
                          class="row g-3">

                        @csrf
                        @method('PUT')

                        <!-- Tên kho -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-semibold">Tên kho</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="warehouse-name" 
                                   name="name"
                                   placeholder="Nhập tên kho..." 
                                   required 
                                   value="{{ $warehouse->name }}">
                        </div>

                        <!-- Loại kho -->
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-semibold">Loại kho</label>
                            <select name="category_id" id="warehouse_category_id" class="form-select">
                                <option value="{{ $warehouse->category?->id }}" selected>
                                    {{ $warehouse->category?->name ?? 'Chọn loại kho' }}
                                </option>
                                {!! $CategoryOptions !!}
                            </select>
                        </div>

                        <!-- Trạng thái -->
                        <div class="col-md-6 mb-3">
                            <label for="status_id" class="form-label fw-semibold">Trạng thái</label>
                            <select name="status_id" id="warehouse_status_id" class="form-select">
                                <option value="{{ $warehouse->status?->id }}" selected>
                                    {{ $warehouse->status?->name ?? 'Chọn trạng thái' }}
                                </option>
                                {!! $StatusOptions !!}
                            </select>
                        </div>

                        <!-- Địa chỉ -->
                        <div class="col-md-6 mb-3">
                            <label for="address" class="form-label fw-semibold">Địa chỉ</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="warehouse-address" 
                                   name="address"
                                   placeholder="Nhập địa chỉ kho..." 
                                   value="{{ $warehouse->address }}">
                        </div>

                        <!-- Ghi chú -->
                        <div class="col-12 mb-3">
                            <label for="note" class="form-label fw-semibold">Ghi chú</label>
                            <textarea name="note" id="warehouse-note" class="form-control" rows="3">{{ $warehouse->note }}</textarea>
                        </div>

                        <!-- Kích thước -->
                        <div class="col-md-6 mb-3">
                            <label for="size" class="form-label fw-semibold">Kích thước (m²)</label>
                            <input type="number" step="0.01" 
                                   class="form-control" 
                                   id="warehouse-size" 
                                   name="size"
                                   placeholder="Nhập diện tích kho..." 
                                   value="{{ $warehouse->size }}">
                        </div>

                        <!-- Submit -->
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-primary">Lưu</button>
                            <a href="{{ route('warehouses.index') }}" class="btn btn-secondary ms-2">Hủy</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>
@endsection
