@extends('admin.layouts.admin')

@section('content')

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="fas fa-comments text-success me-2"></i>
                Quản lý bình luận
            </h4>
            <p class="text-muted mb-0">Tổng cộng: <strong>{{ $items->total() }}</strong> bình luận</p>
        </div>
        <div class="input-group" style="width: 300px;">
            <span class="input-group-text">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" class="form-control" placeholder="Tìm kiếm...">
        </div>
    </div>

    <!-- Bảng bình luận -->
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
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $item->name }}</strong>
                                            <div class="text-muted small">ID: {{ $item->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="align-middle">
                                    <a href="mailto:{{ $item->email }}" class="text-decoration-none">
                                        {{ $item->email }}
                                    </a>
                                </td>
                                
                                <td class="align-middle">
                                    <div class="text-truncate" style="max-width: 200px;">
                                        {{ $item->detail }}
                                    </div>
                                    <small class="text-muted">{{ Str::words($item->detail, 5) }}</small>
                                </td>
                                
                                <td class="text-center align-middle">
                                    <form action="{{ route('article_comments.warehouse_active', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $item->status == 'active' ? 'btn-success' : ($item->status == 'pending' ? 'btn-warning' : 'btn-danger') }}">
                                            @if($item->status == 'active')
                                                <i class="fas fa-check-circle me-1"></i> Đã duyệt
                                            @elseif($item->status == 'pending')
                                                <i class="fas fa-clock me-1"></i> Chờ duyệt
                                            @else
                                                <i class="fas fa-ban me-1"></i> {{ ucfirst($item->status) }}
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                
                                <td class="text-center align-middle">
                                    <div class="small">
                                        {{ $item->created_at->format('d/m/Y') }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $item->created_at->format('H:i') }}
                                    </div>
                                </td>
                                
                                <td class="text-center align-middle">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('article_comments.warehouse_detail', $item->id) }}" 
                                           class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>Xem
                                        </a>
                                        <a href="{{ route('article_comments.warehouse_delete', $item->id) }}" 
                                           onclick="return confirm('Xóa bình luận của {{ addslashes($item->name) }}?')"
                                           class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        
                        @if($items->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-comment-slash fa-2x text-muted mb-3"></i>
                                    <h5 class="text-muted">Không có bình luận nào</h5>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Hiển thị {{ $items->firstItem() ?: 0 }} đến {{ $items->lastItem() ?: 0 }} của {{ $items->total() }} bình luận
                </div>
                <div>
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection