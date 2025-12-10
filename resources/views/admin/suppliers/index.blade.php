@extends('admin.layouts.admin')

@section('title')
    <title>Danh sách nhà cung cấp</title>
@endsection

@section('content')
<main class="app-main">
    <!--begin::App Content Header-->
    @include('admin.partials.content-header', ['name' => 'Trang chủ', 'key' => 'Quản lý nhà cung cấp'])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <!-- Thêm mới nhà cung cấp -->
                <div class="col-12 mb-3">
                    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">Thêm nhà cung cấp mới</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <!--begin::Table -->
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th class="bg-primary text-light" style="width:5%">#</th>
                                <th class="bg-primary text-light" style="width:25%">Tên nhà cung cấp</th>
                                <th class="bg-primary text-light" style="width:20%">Người liên hệ</th>
                                <th class="bg-primary text-light" style="width:15%">Điện thoại</th>
                                <th class="bg-primary text-light" style="width:15%">Email</th>
                                <th class="bg-primary text-light" style="width:20%">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suppliers as $index => $supplier)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $supplier->supplier_name }}</td>
                                    <td>{{ $supplier->contact_name }}</td>
                                    <td>{{ $supplier->phone }}</td>
                                    <td>{{ $supplier->email }}</td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('suppliers.edit',['id' => $supplier->id ]) }}" 
                                               class="btn btn-sm btn-success px-3">Sửa</a>
                                            <a href="{{ route('suppliers.delete',['id' => $supplier->id ]) }}" 
                                               class="btn btn-sm btn-danger px-3"
                                               onclick="return confirm('Bạn có chắc muốn xóa nhà cung cấp này?')">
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
                <div class="col-12">
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
@endsection
