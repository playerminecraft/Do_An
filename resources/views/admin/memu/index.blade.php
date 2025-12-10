@extends('admin.layouts.admin')

@section('title')
    <title>Quản lý đơn vị sản phẩm</title>
@endsection

@section('content')
<main class="app-main">
    @include('admin.partials.content-header', ['name' => 'Quản lý đơn vị sản phẩm', 'key' => 'Danh sách'])
    <div class="app-content">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-12">
                    <a href="{{ route('product_units.create') }}" class="btn btn-primary">Thêm đơn vị mới</a>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <table class="table text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>Tên đơn vị</th>
                                <th>Ký hiệu</th>

                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($units as $index => $unit)
                                <tr>
                                    <th>{{ $index + 1 }}</th>
                                    <td>{{ $unit->id }}</td>
                                    <td>{{ $unit->unit_name }}</td>
                                    <td>{{ $unit->symbol }}</td>

                                    <td class="text-center align-middle">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('product_units.edit',['id' => $unit->id ]) }}" 
                                            class="btn btn-sm btn-success px-3">Sửa</a>
                                            <a href="{{ route('product_units.delete',['id' => $unit->id ]) }}" 
                                            class="btn btn-sm btn-danger px-3"
                                            onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                            Xóa
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $units->links() }}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
