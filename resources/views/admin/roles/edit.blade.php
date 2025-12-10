@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Sửa quyền cho loại người dùng: {{ $userType->name }}</h3>

    <form action="{{ route('roles.update', $userType->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Các quyền (Functions)</label>
            <div class="row">
                @foreach($functions as $function)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="functions[]" value="{{ $function->id }}"
                                   id="function-{{ $function->id }}"
                                   {{ $userType->roles->pluck('functions_id')->contains($function->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="function-{{ $function->id }}">
                                {{ $function->name }} <br>
                                <small class="text-muted">{{ $function->descriptions }}</small>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-success">Cập nhật quyền</button>
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
