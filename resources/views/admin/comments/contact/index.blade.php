@extends('admin.layouts.admin')

@section('content')

<div class="container-fluid">
    <h4 class="mb-3">Danh sách liên hệ / góp ý</h4>

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Người gửi</th>
                        <th>Email</th>
                        <th>Trạng thái</th>
                        <th>Ngày gửi</th>
                        <th>Hành động</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($items as $key => $item)
                        <tr>
                            <td>{{ $items->firstItem() + $key }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>

                            <td>
                                <span class="badge {{ $item->status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>

                            <td>
                                <a href="{{ route('contact_comments.detail', $item->id) }}"
                                   class="btn btn-info btn-sm">Xem</a>

                                <form action="{{ route('contact_comments.active', $item->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    <button class="btn btn-warning btn-sm">
                                        Đánh dấu
                                    </button>
                                </form>

                                <a href="{{ route('contact_comments.delete', $item->id) }}"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Xóa liên hệ này?')">
                                   Xóa
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

            {{ $items->links() }}
        </div>
    </div>
</div>

@endsection
