@extends('admin.layouts.admin')

@section('title')
    <title>Chi tiết bình luận sản phẩm</title>
@endsection

@section('content')
<main class="app-main">
  <div class="app-content">
    <div class="container-fluid">

      <h3 class="mb-3"><i class="fas fa-comment text-success"></i> Chi tiết bình luận sản phẩm</h3>

      <div class="card mb-4">
        <div class="card-body">

          <div class="row mb-3">
            <div class="col-md-4 fw-bold">Tên người bình luận:</div>
            <div class="col-md-8">{{ $item->name }}</div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4 fw-bold">Email:</div>
            <div class="col-md-8">{{ $item->email }}</div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4 fw-bold">Sản phẩm:</div>
            <div class="col-md-8">
              {{ optional($item->product)->title ?? 'Không xác định' }}
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4 fw-bold">Nội dung bình luận:</div>
            <div class="col-md-8">
              <div class="border p-3 rounded bg-light">
                {{ $item->detail }}
              </div>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4 fw-bold">Trạng thái:</div>
            <div class="col-md-8">
              <form action="{{ route('product_comments.active', $item->id) }}" method="POST">
                @csrf
                <button class="btn btn-sm {{ $item->status === 'approved' ? 'btn-success' : 'btn-warning' }}">
                  {{ $item->status === 'approved' ? 'Đã duyệt' : 'Chờ duyệt' }}
                </button>
              </form>
            </div>
          </div>

        </div>
      </div>

      <a href="{{ route('product_comments.index') }}" class="btn btn-secondary">
        ← Quay lại danh sách
      </a>

      <a href="{{ route('product_comments.delete', $item->id) }}"
         onclick="return confirm('Xóa bình luận này?')"
         class="btn btn-danger">
        <i class="fas fa-trash-alt"></i> Xóa bình luận
      </a>

    </div>
  </div>
</main>
@endsection
