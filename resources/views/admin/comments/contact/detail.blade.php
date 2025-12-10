@extends('admin.layouts.admin')

@section('content')

<div class="container-fluid">

    <h4 class="mb-3">Chi tiết liên hệ / góp ý</h4>

    <div class="card">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Tên người gửi:</div>
                <div class="col-md-8">{{ $item->name }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Email:</div>
                <div class="col-md-8">{{ $item->email }}</div>
            </div>

            @if($item->phone)
            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Số điện thoại:</div>
                <div class="col-md-8">{{ $item->phone }}</div>
            </div>
            @endif

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Trạng thái:</div>
                <div class="col-md-8">

                    <form action="{{ route('contact_comments.active', $item->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm {{ $item->status == 'pending' ? 'btn-warning' : 'btn-success' }}">
                            {{ $item->status }}
                        </button>
                    </form>

                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Nội dung:</div>
                <div class="col-md-8">
                    <div class="border rounded p-3 bg-light">
                        {!! nl2br(e($item->detail)) !!}
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-8 offset-md-4">

                    <a href="{{ route('contact_comments.index') }}" class="btn btn-secondary">
                        ← Quay lại danh sách
                    </a>

                    <a href="{{ route('contact_comments.delete', $item->id) }}"
                       class="btn btn-danger"
                       onclick="return confirm('Xóa liên hệ này?')">
                        Xóa
                    </a>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
