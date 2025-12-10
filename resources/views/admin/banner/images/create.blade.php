@extends('admin.layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Thêm ảnh cho Banner: {{ $banner->title }}</h2>

    <form action="{{ route('banner.images.store', $banner->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="image_url" class="form-label fw-semibold">Ảnh giới thiệu</label>
            <input class="form-control" type="file" id="formFile" name="image_url">
        </div>

        <div class="mb-3">
            <label>Caption</label>
            <input type="text" name="caption" class="form-control">
        </div>

        <div class="mb-3">
            <label>Order</label>
            <input type="number" name="order" value="0" class="form-control">
        </div>

        <div class="mb-3">
            <label>Active</label>
            <select name="active" class="form-control">
                <option value="1">Hiển thị</option>
                <option value="0">Ẩn</option>
            </select>
        </div>

        <button class="btn btn-success">Lưu</button>
        <a class="btn btn-secondary" href="{{ route('banner.images.index', $banner->id) }}">Quay lại</a>

    </form>
</div>
@endsection
