@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Thêm chức danh</h3>

    <form action="{{ route('user_types.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tên chức danh</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="descriptions" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('user_types.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
