@extends('admin.layouts.admin')

@section('content')

<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-comments text-success me-2"></i>
                Bình luận sản phẩm
            </h4>
            <p class="text-muted mb-0">Tổng cộng: <strong>{{ $items->total() }}</strong> bình luận</p>
        </div>

        <div class="input-group" style="width: 280px;">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" class="form-control" placeholder="Tìm kiếm...">
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th>Người gửi</th>
                            <th>Email</th>
                            <th>Nội dung</th>
                            <th>Sản phẩm</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Ngày gửi</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($items as $key => $item)
                        <tr>
                            <td class="text-center align-middle">
                                <span class="badge bg-secondary">
                                    {{ $key + 1 + (($items->currentPage() - 1) * $items->perPage()) }}
                                </span>
                            </td>

                            <td class="align-middle">
                                <strong>{{ $item->name }}</strong><br>
                                <small class="text-muted">#{{ $item->id }}</small>
                            </td>

                            <td class="align-middle">
                                <a href="mailto:{{ $item->email }}">{{ $item->email }}</a>
                            </td>

                            <td class="align-middle">
                                <div class="text-truncate" style="max-width: 220px;">
                                    {{ $item->detail }}
                                </div>
                            </td>

                            <td class="align-middle">
                                {{ optional($item->product)->title ?? 'Không xác định' }}
                            </td>

                            <td class="text-center align-middle">
                                <form action="{{ route('product_comments.active', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm 
                                            {{ $item->status == 'approved' ? 'btn-success' : 'btn-warning' }}">
                                        {{ $item->status == 'approved' ? 'Đã duyệt' : 'Chờ duyệt' }}
                                    </button>
                                </form>
                            </td>

                            <td class="text-center align-middle">
                                <div class="small">{{ $item->created_at->format('d/m/Y') }}</div>
                                <div class="text-muted small">{{ $item->created_at->format('H:i') }}</div>
                            </td>

                            <td class="text-center align-middle">
                                <div class="btn-group">
                                    <a href="{{ route('product_comments.detail', $item->id) }}"
                                        class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Xem
                                    </a>

                                    <a href="{{ route('product_comments.delete', $item->id) }}"
                                       onclick="return confirm('Xóa bình luận này?')"
                                       class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i> Xóa
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if($items->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-comment-slash fa-2x"></i>
                                <p class="mt-3">Không có bình luận nào</p>
                            </td>
                        </tr>
                        @endif

                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="card-footer d-flex justify-content-between">
            <div class="text-muted">
                Hiển thị {{ $items->firstItem() }}–{{ $items->lastItem() }} /
                {{ $items->total() }} bình luận
            </div>
            {{ $items->links() }}
        </div>

    </div>

</div>

@endsection
