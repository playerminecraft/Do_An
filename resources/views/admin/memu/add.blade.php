@extends('admin.layouts.admin')

@section('title')
    <title>Thêm đơn vị sản phẩm</title>
@endsection

@section('content')
<main class="app-main">
    @include('admin.partials.content-header', ['name' => 'Quản lý đơn vị sản phẩm', 'key' => 'Thêm mới'])
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <form action="{{ route('product_units.store') }}" method="POST">
                        @csrf
                        <div class="mb-3 col-3">
                            <label for="unit_name" class="form-label">Tên đơn vị</label>
                            <input type="text" class="form-control" id="unit_name" name="unit_name" value="{{ old('unit_name') }}">
                        </div>
                        <div class="mb-3 col-3">
                            <label for="symbol" class="form-label">Ký hiệu</label>
                            <input type="text" class="form-control" id="symbol" name="symbol" value="{{ old('symbol') }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
