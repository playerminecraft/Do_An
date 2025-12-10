@extends('admin.layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Danh sách Banner</h2>
    <a href="{{ route('banner.create') }}" class="btn btn-primary mb-3">Thêm Banner</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Tiêu đề</th>
                <th>Page</th>
                <th>Ngày tạo</th>
                <th>Ảnh</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($banners as $banner)
                <tr>
                    <td>{{ $banner->id }}</td>
                    <td>{{ $banner->title }}</td>
                    <td>{{ $banner->page }}</td>
                    <td>{{ $banner->created_at }}</td>
                    <td>
                        <a class="btn btn-info btn-sm" href="{{ route('banner.images.index', $banner->id) }}">
                            Quản lý ảnh
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('banner.edit', $banner->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                        <form action="{{ route('banner.destroy', $banner->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa banner?')">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Không có dữ liệu</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
