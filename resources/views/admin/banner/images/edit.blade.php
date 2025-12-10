@extends('admin.layouts.admin')

@section('title')
    <title>Sửa ảnh banner</title>
@endsection

@section('content')
<div class="container mt-4">

    <h2>Sửa ảnh banner</h2>

    <form action="{{ route('banner.images.update', $image->id) }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Ảnh hiện tại -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Ảnh hiện tại</label><br>
            @if($image->image_url)
                <img src="{{ asset($image->image_url) }}" alt="Banner Image" 
                     class="img-thumbnail mb-2" style="max-height: 200px;">
            @else
                <p class="text-muted">Chưa có ảnh</p>
            @endif
        </div>

        <!-- Upload ảnh mới -->
        <div class="mb-3">
            <label for="image_url" class="form-label fw-semibold">Chọn ảnh mới</label>
            <input class="form-control" type="file" id="image_url" name="image_url" accept="image/*">
            <small class="text-muted">Để trống nếu không muốn thay đổi ảnh.</small>
        </div>

        <!-- Caption -->
        <div class="mb-3">
            <label for="caption" class="form-label">Caption</label>
            <input type="text" id="caption" name="caption" class="form-control" 
                   value="{{ old('caption', $image->caption) }}">
        </div>

        <!-- Order -->
        <div class="mb-3">
            <label for="order" class="form-label">Thứ tự hiển thị</label>
            <input type="number" id="order" name="order" class="form-control" 
                   value="{{ old('order', $image->order) }}">
        </div>

        <!-- Active -->
        <div class="mb-3">
            <label for="active" class="form-label">Trạng thái</label>
            <select id="active" name="active" class="form-select">
                <option value="1" @selected($image->active)>Hiển thị</option>
                <option value="0" @selected(!$image->active)>Ẩn</option>
            </select>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a class="btn btn-secondary" href="{{ route('banner.images.index', $image->banner_id) }}">
            Quay lại
        </a>
    </form>

</div>
@endsection
