<!-- resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
    <title>Quản lý bài viết</title>
@endsection

@section('content')
<main class="app-main">

    <!--begin::App Content Header-->
    @include('admin.partials.content-header', [
        'name' => 'Trang chủ',
        'key'  => 'Quản lý bài viết'
    ])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <a href="{{ route('articles.create') }}" class="btn btn-primary">Thêm bài viết mới</a>

                    <form action="{{ route('articles.index') }}" method="GET" class="d-flex col-3 ms-auto">
                        <select name="category_id" class="form-select me-2" onchange="this.form.submit()">
                            <option value="">-- Lọc theo danh mục --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <!--begin::Table -->
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>Ảnh minh họa</th>
                                <th>Loại bài viết</th>
                                <th>Tiêu đề</th>
                                <th>Ngày tạo</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($articles as $index => $article)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $article->id }}</td>
                                    <td>
                                        <img src="{{ asset($article->thumbnail) }}" alt="Thumbnail" width="100">
                                    </td>
                                    <td>{{ $article->category->name }}</td>
                                    <td>{{ $article->title }}</td>
                                    <td>{{ $article->created_at }}</td>
                                    <td>
                                        @switch($article->status)
                                            @case('published')
                                                <span class="badge bg-success">Đã xuất bản</span>
                                                @break

                                            @case('hidden')
                                                <span class="badge bg-warning text-dark">Đang ẩn</span>
                                                @break

                                            @case('draft')
                                                <span class="badge bg-secondary">Bản nháp</span>
                                                @break
                                        @endswitch
                                    </td>

                                    <td class="text-center align-middle">
                                        <div class="d-flex justify-content-center gap-2">
                                            
                                            {{-- Nút Chi tiết luôn hiển thị --}}
                                            <a href="{{ route('articles.detail',['id' => $article->id ]) }}" 
                                            class="btn btn-sm btn-primary px-3">Chi tiết</a>

                                            @php
                                                $blockedCategories = ['Dịch vụ thuê kho', 'Giới thiệu công ty'];
                                                $isBlocked = in_array($article->category->name, $blockedCategories);
                                            @endphp

                                            {{-- Nếu KHÔNG thuộc danh mục cấm thì mới cho sửa/xóa --}}
                                            @if(!$isBlocked)
                                                <a href="{{ route('articles.edit',['id' => $article->id ]) }}" 
                                                class="btn btn-sm btn-success px-3">Sửa</a>

                                                <a href="{{ route('articles.delete',['id' => $article->id ]) }}" 
                                                class="btn btn-sm btn-danger px-3"
                                                onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                                Xóa
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                </tr>
                            @endforeach   
                        </tbody>
                    </table>
                    <!--end::Table -->
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12 d-flex justify-content-end">
                    {{ $articles->links() }}
                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>
@endsection
