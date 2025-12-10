 @extends('admin.layouts.admin')   

 @section('content')
<h1>Báo cáo thống kê</h1>

<div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Tổng bài viết</h5>
                <p>{{ $articlesCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Tổng sản phẩm</h5>
                <p>{{ $productsCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5>Tổng đơn hàng</h5>
                <p>{{ $ordersCount }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Tổng yêu cầu liên hệ</h5>
                <p>{{ $contactRequestsCount }}</p>
            </div>
        </div>
    </div>
</div>

<h3 class="mt-4">Thống kê đơn hàng theo trạng thái</h3>
<ul>
    @foreach($ordersByStatus as $status)
        @php
            $statusText = [
                'pending' => 'Chờ xử lý',
                'confirmed' => 'Đã xác nhận',
                'cancelled' => 'Đã hủy',
            ][$status->status] ?? $status->status;
        @endphp

        <li>{{ $statusText }}: {{ $status->total }} đơn</li>
    @endforeach
</ul>


<h3 class="mt-4">Thống kê bài viết theo danh mục</h3>
<ul>
    @foreach($articlesByCategory as $cat)
        <li>{{ $cat->name }}: {{ $cat->total }} bài</li>
    @endforeach
</ul>


@endsection