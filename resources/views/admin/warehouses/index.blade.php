<!-- resources/views/admin/warehouses/index.blade.php -->

@extends('admin.layouts.admin')

@section('title')
    <title>Quản lý kho</title>
@endsection

@section('content')
<main class="app-main">

    <!--begin::App Content Header-->
    @include('admin.partials.content-header', [
        'name' => 'Trang chủ',
        'key'  => 'Quản lý kho'
    ])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <a href="{{ route('warehouses.create') }}" class="btn btn-primary">Thêm kho mới</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <!--begin::Table -->
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>Loại kho</th>
                                <th>Tên kho</th>
                                <th>Địa chỉ</th>
                                <th>Ghi chú</th>
                                <th>Kích thước (m²)</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($warehouses as $index => $warehouse)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $warehouse->id }}</td>
                                    <td>{{ $warehouse->category->name }}</td>
                                    <td>{{ $warehouse->name }}</td>
                                    <td>{{ $warehouse->address }}</td>
                                    <td>{{ $warehouse->note }}</td>
                                    <td>{{ $warehouse->size }}</td>
                                    <td>
                                        <span class="badge {{ $warehouse->status->name === 'Hoạt động' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $warehouse->status->name }}
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('warehouses.edit',['id' => $warehouse->id ]) }}" 
                                            class="btn btn-sm btn-success px-3">Sửa</a>
                                            <a href="{{ route('warehouses.delete',['id' => $warehouse->id ]) }}" 
                                            class="btn btn-sm btn-danger px-3"
                                            onclick="return confirm('Bạn có chắc muốn xóa kho này?')">
                                            Xóa
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach   
                        </tbody>
                    </table>
                    <!--end::Table -->
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12 d-flex justify-content-end">
                    {{ $warehouses->links() }}
                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>
@endsection
