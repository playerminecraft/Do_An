@extends('admin.layouts.admin')

@section('content')

<div class="container-fluid">

    <h4 class="mb-3">Chi tiết phản hồi – Dịch vụ thuê kho</h4>

    {{-- flash message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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

            @if ($item->phone)
            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Số điện thoại:</div>
                <div class="col-md-8">{{ $item->phone }}</div>
            </div>
            @endif

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Thuộc bài viết:</div>
                <div class="col-md-8">
                    @if($item->article)
                        {{ $item->article->title }}
                    @else
                        <span class="text-danger">Không xác định</span>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Danh mục:</div>
                <div class="col-md-8">
                    {{ $item->article->category->name ?? 'Không xác định' }}
                </div>
            </div>

            {{-- Trạng thái + form active --}}
            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Trạng thái:</div>
                <div class="col-md-8 d-flex align-items-center gap-2">
                    {{-- badge --}}
                    @php
                        $isPending = ($item->status === 'pending');
                    @endphp

                    <span class="badge {{ $isPending ? 'bg-warning text-dark' : 'bg-success' }}">
                        {{ ucfirst($item->status) }}
                    </span>

                    {{-- form toggle trạng thái --}}
                    <form id="toggle-status-form" action="{{ route('article_comments.warehouse_active', $item->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit"
                                class="btn btn-sm {{ $isPending ? 'btn-outline-success' : 'btn-outline-secondary' }}"
                                onclick="return confirm('Bạn có chắc muốn {{ $isPending ? 'xác nhận' : 'hoàn tác' }} trạng thái phản hồi này?')">
                            {{ $isPending ? 'Xác nhận phản hồi' : 'Hoàn tác xác nhận' }}
                        </button>
                    </form>

                    {{-- show updated at if different --}}
                    @if($item->updated_at && $item->updated_at->gt($item->created_at))
                        <small class="text-muted ms-2">Cập nhật: {{ $item->updated_at->format('d/m/Y H:i') }}</small>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">Nội dung phản hồi:</div>
                <div class="col-md-8">
                    <div class="border rounded p-3 bg-light">
                        {!! nl2br(e($item->detail)) !!}
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-8 offset-md-4 d-flex gap-2">
                    <a href="{{ route('article_comments.warehouse') }}" class="btn btn-secondary">
                        ← Quay lại danh sách
                    </a>

                    <a href="{{ route('article_comments.warehouse_delete', $item->id) }}"
                       class="btn btn-danger"
                       onclick="return confirm('Xóa phản hồi này?')">
                        Xóa phản hồi
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
