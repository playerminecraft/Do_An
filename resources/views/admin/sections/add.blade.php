<!-- resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
    <title>Thêm bài viết mới</title>
@endsection

@section('content')
<main class="app-main">

    <!--begin::App Content Header-->
    @include('admin.partials.content-header', [
        'name' => 'Quản lý bài viết',
        'key'  => 'Thêm bài viết mới'
    ])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!--begin::Card-->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fa fa-plus-circle me-2"></i>Thêm bài viết mới</h5>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="title" class="form-label fw-semibold">Tiêu đề</label>
                                        <input type="text" class="form-control" id="articles-title" name="title"
                                            placeholder="Nhập tiêu đề bài viết..." required>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="thumbnail" class="form-label fw-semibold">Ảnh giới thiệu</label>
                                        <input class="form-control" type="file" id="formFile" name="thumbnail">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="category_id" class="form-label fw-semibold">Danh mục</label>
                                        <select name="category_id" class="form-select" required>
                                            <option disabled selected>-- Chọn danh mục --</option>
                                            {!! $htmlOptions !!}
                                        </select>
                                    </div>

                                </div>

                                <div class="mb-4">
                                    <label for="content" class="form-label fw-semibold">Nội dung</label>
                                    <textarea class="form-control ckeditor" id="articles-content" name="content" rows="5"
                                        placeholder="Nhập nội dung chi tiết..." required></textarea>
                                </div>

                                <!-- Tags Table -->
                                <div class="table-responsive mb-4">
                                    <table class="table table-bordered table-hover align-middle text-center">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>#</th>
                                                <th>ID</th>
                                                <th>Tên tag</th>
                                                <th>Chọn</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tags as $index => $tag)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $tag->id }}</td>
                                                    <td class="text-start ps-4">{{ $tag->name }}</td>
                                                    <td>
                                                        <div class="form-check d-flex justify-content-center">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="tag_id[]" value="{{ $tag->id }}" id="tag{{ $tag->id }}">
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                     
                                </div>
                                <!-- End Tags Table -->

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-2"></i>Lưu bài viết
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!--end::Card-->

                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>
@endsection
