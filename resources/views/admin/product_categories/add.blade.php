@extends('admin.layouts.admin')

@section('title')
    <title>Thêm danh mục sản phẩm</title>
@endsection

@section('content')
<main class="app-main">
    @include('admin.partials.content-header', ['name' => 'Quản lý danh mục sản phẩm', 'key' => 'Thêm mới'])
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <form action="{{ route('product_categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3 col-4">
                            <label for="name" class="form-label">Tên danh mục</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
