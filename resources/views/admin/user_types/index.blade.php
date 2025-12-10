@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Danh sách chức danh (User Types)</h3>
    <a href="{{ route('user_types.create') }}" class="btn btn-success mb-3">+ Thêm chức danh</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tên chức danh</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($userTypes as $type)
            <tr>
                <td>{{ $type->name }}</td>
                <td>{{ $type->descriptions }}</td>
                <td>
                    <a href="{{ route('user_types.edit', $type->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('user_types.destroy', $type->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $userTypes->links() }}
</div>
@endsection
