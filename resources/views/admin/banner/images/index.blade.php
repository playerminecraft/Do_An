@extends('admin.layouts.admin')

@section('content')
<div class="container mt-4">

    <h2>Ảnh của Banner: {{ $banner->title }}</h2>

    <a href="{{ route('banner.images.create', $banner->id) }}" class="btn btn-primary mb-3">
        Thêm ảnh
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Hình</th>
                <th>Caption</th>
                <th>Order</th>
                <th>Active</th>
                <th>Hành động</th>
            </tr>
        </thead>

        <tbody>
            @forelse($images as $img)
                <tr>
                    <td>{{ $img->id }}</td>
                    <td><img src="{{  asset($img->image_url ) }}" width="120" /></td>
                    <td>{{ $img->caption }}</td>
                    <td>{{ $img->order }}</td>
                    <td>{{ $img->active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('banner.images.edit', $img->id) }}"
                           class="btn btn-warning btn-sm">Sửa</a>

                        <form action="{{ route('banner.images.destroy', $img->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Xóa ảnh?')"
                                    class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Không có ảnh</td></tr>
            @endforelse
        </tbody>
    </table>

    <a class="btn btn-secondary" href="{{ route('banner.index') }}">Quay lại</a>
</div>
@endsection
