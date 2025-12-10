@extends('admin.layouts.admin')

@section('title')
    <title>Danh mục sản phẩm</title>
@endsection

@section('content')
<main class="app-main">
    @include('admin.partials.content-header', ['name' => 'Quản lý danh mục sản phẩm', 'key' => 'Danh sách'])
    <div class="app-content">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-12">
                    <a href="{{ route('product_categories.create') }}" class="btn btn-primary">Thêm danh mục mới</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <table class="table text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>Tên danh mục</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $index => $category)
                            <tr>
                                <th>{{ $index + 1 }}</th>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->name }}</td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('product_categories.edit',['id' => $category->id ]) }}" 
                                            class="btn btn-sm btn-success px-3">Sửa</a>
                                            <a href="{{ route('product_categories.delete',['id' => $category->id ]) }}" 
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
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
