@extends('admin.layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Thêm Banner</h2>

    <form action="{{ route('banner.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Tiêu đề</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Page</label>
            <input type="text" name="page" class="form-control">
        </div>

        <button class="btn btn-success">Lưu</button>
        <a class="btn btn-secondary" href="{{ route('banner.index') }}">Quay lại</a>
    </form>
</div>
@endsection
