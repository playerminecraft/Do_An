@extends('admin.layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Sửa Banner</h2>

    <form action="{{ route('banner.update', $banner->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tiêu đề</label>
            <input type="text" name="title" class="form-control" value="{{ $banner->title }}" required>
        </div>

        <div class="mb-3">
            <label>Page</label>
            <input type="text" name="page" class="form-control" value="{{ $banner->page }}">
        </div>

        <button class="btn btn-primary">Cập nhật</button>
        <a class="btn btn-secondary" href="{{ route('banner.index') }}">Quay lại</a>
    </form>
</div>
@endsection
