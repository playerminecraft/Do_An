@extends('admin.layouts.admin')

@section('title')
    <title>Chỉnh sửa đơn vị sản phẩm</title>
@endsection

@section('content')
<main class="app-main">
    @include('admin.partials.content-header', ['name' => 'Quản lý đơn vị sản phẩm', 'key' => 'Chỉnh sửa'])
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <form action="{{ route('product_units.update', ['id' => $units->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3 col-3">
                            <label for="unit_name" class="form-label">Tên đơn vị</label>
                            <input type="text" class="form-control" id="unit_name" name="unit_name" value="{{ $units->unit_name }}">
                        </div>
                        <div class="mb-3 col-3">
                            <label for="symbol" class="form-label">Ký hiệu</label>
                            <input type="text" class="form-control" id="symbol" name="symbol" value="{{ $units->symbol }}">
                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
