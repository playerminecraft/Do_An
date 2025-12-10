@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Thêm Role</h3>

    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Loại người dùng</label>
            <select name="user_type_id" class="form-select" required>
                @foreach($userTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Chọn quyền (Functions)</label>
            <div class="row">
                @foreach($functions as $function)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="functions[]" value="{{ $function->id }}"
                                   id="function-{{ $function->id }}">
                            <label class="form-check-label" for="function-{{ $function->id }}">
                                {{ $function->name }} <br>
                                <small class="text-muted">{{ $function->descriptions }}</small>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
