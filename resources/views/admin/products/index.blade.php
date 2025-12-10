@extends('admin.layouts.admin')

@section('title')
    <title>Quản lý sản phẩm</title>
@endsection

@section('content')
<main class="app-main">

    @include('admin.partials.content-header', [
        'name' => 'Trang chủ',
        'key'  => 'Quản lý sản phẩm'
    ])

    <div class="app-content">
        <div class="container-fluid">

            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <a href="{{ route('products.create') }}" class="btn btn-primary">Thêm sản phẩm mới</a>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Giá tham khảo (VNĐ)</th>
                                <th>Đơn vị</th>
                                <th>Hạn sử dụng (tháng)</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $index => $product)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->product_name }}</td>
                                    <td>{{ $product->category ? $product->category->name : '-' }}</td>
                                    <td>{{ $product->price ? number_format($product->price, 0, ',', '.') : '-' }}</td>
                                    <td>{{ $product->unit ? $product->unit->unit_name : '-' }}</td>
                                    <td>{{ $product->expiry_period ?? '-' }}</td>
                                    <td>
                                        @if($product->status === 'visible')
                                            <span class="badge bg-success">Hiển thị</span>
                                        @else
                                            <span class="badge bg-secondary">Ẩn</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="{{ route('products.detail', ['id' => $product->id ]) }}" 
                                               class="btn btn-sm btn-primary px-3">Chi tiết</a>
                                            <a href="{{ route('products.edit', ['id' => $product->id ]) }}" 
                                               class="btn btn-sm btn-success px-3">Sửa</a>
                                            <a href="{{ route('products.delete', ['id' => $product->id ]) }}" 
                                               class="btn btn-sm btn-danger px-3"
                                               onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                               Xóa
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach   
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12 d-flex justify-content-end">
                    {{ $products->links() }}
                </div>
            </div>

        </div>
    </div>

</main>
@endsection
