@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Danh sách phân quyền theo loại người dùng</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Loại người dùng</th>
                <th>Các quyền (Functions)</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($userTypes as $type)
            <tr>
                <td>{{ $type->name }}</td>
                <td>
                    @forelse($type->roles as $role)
                        @if($role->function)
                            <span class="badge bg-primary">{{ $role->function->name }}</span>
                        @endif
                    @empty
                        <span class="text-muted">Chưa có quyền nào</span>
                    @endforelse
                </td>
                <td>
                    <a href="{{ route('roles.edit', $type->id) }}" class="btn btn-primary btn-sm">Sửa quyền</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $userTypes->links() }}
</div>
@endsection
