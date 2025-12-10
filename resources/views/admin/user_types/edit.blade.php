@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Sửa chức danh</h3>

    <form action="{{ route('user_types.update', $userType->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tên chức danh</label>
            <input type="text" name="name" class="form-control" value="{{ $userType->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="descriptions" class="form-control">{{ $userType->descriptions }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('user_types.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
