@extends('admin.layouts.admin')

@section('title')
    <title>Chi tiết kho</title>
@endsection

@section('content')
<main class="app-main">

    <!-- App Content Header -->
    @include('admin.partials.content-header', ['name' => 'Trang chủ', 'key' => 'Quản lý kho'])

    <div class="app-content">
        <div class="container-fluid">

            <!-- Back Button -->
            <div class="mb-4">
                <a href="{{ route('warehouses.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i> Trở về
                </a>
            </div>

            <!-- Warehouse Card -->
            <div class="card shadow-sm border-0 mx-auto" style="max-width: 900px;">
                <div class="card-body">

                    <!-- Meta Info -->
                    <div class="mb-3 text-muted small d-flex flex-wrap gap-3 align-items-center">
                        @if($warehouse->category)
                            <span><i class="bi bi-bookmark"></i> {{ $warehouse->category->name }}</span>
                        @endif

                        @if($warehouse->status)
                            <span>
                                <i class="bi bi-info-circle"></i> 
                                {{ $warehouse->status->name }}
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h2 class="fw-bold mb-4">{{ $warehouse->name }}</h2>

                    <!-- Warehouse Info -->
                    <div class="mb-4">
                        @if($warehouse->address)
                            <p><strong>Địa chỉ:</strong> {{ $warehouse->address }}</p>
                        @endif

                        @if($warehouse->note)
                            <p><strong>Ghi chú:</strong> {{ $warehouse->note }}</p>
                        @endif

                        @if($warehouse->size)
                            <p><strong>Kích thước:</strong> {{ $warehouse->size }} m²</p>
                        @endif

                        <p><strong>Ngày tạo:</strong> {{ $warehouse->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('warehouses.edit', $warehouse->id) }}" 
                           class="btn btn-success btn-sm">
                           <i class="bi bi-pencil me-1"></i> Chỉnh sửa
                        </a>

                        <a href="{{ route('warehouses.delete', $warehouse->id) }}" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn xóa kho này?')">
                           <i class="bi bi-trash me-1"></i> Xóa
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
@endsection
