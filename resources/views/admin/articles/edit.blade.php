<!-- resources/views/articles/edit.blade.php -->

@extends('admin.layouts.admin')

@section('title')
    <title>Chỉnh sửa bài viết</title>
@endsection

@section('content')
<main class="app-main">

    <!--begin::App Content Header-->
    @include('admin.partials.content-header', [
        'name' => 'Quản lý bài viết',
        'key'  => 'Chỉnh sửa bài viết'
    ])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <form action="{{ route('articles.update', ['id' => $articles->id]) }}" 
                          method="POST" 
                          enctype="multipart/form-data" 
                          class="row g-3">

                        @csrf
                        @method('PUT')

                        <!-- Tiêu đề & Ảnh giới thiệu -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="title" class="form-label fw-semibold">Tiêu đề</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="articles-title" 
                                       name="title"
                                       placeholder="Nhập tiêu đề bài viết..." 
                                       required 
                                       value="{{ $articles->title }}">
                            </div>

                            <div class="col-md-6">
                                <label for="thumbnail" class="form-label fw-semibold">Ảnh giới thiệu</label>
                                <input type="file" name="thumbnail" id="thumbnail" class="form-control">
                                @if($articles->thumbnail)
                                    <img src="{{ asset($articles->thumbnail) }}" 
                                         alt="Thumbnail" 
                                         class="img-thumbnail mt-2" 
                                         width="120">
                                @endif
                            </div>
                        </div>

                        <!-- Danh mục -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="category_id" class="form-label fw-semibold">Danh mục</label>
                                <select name="category_id" id="article_category_id" class="form-select">
                                    <option value="{{ $articles->category?->id }}" selected>
                                        {{ $articles->category?->name ?? 'Chọn danh mục' }}
                                    </option>
                                    {!! $htmlOptions !!}
                                </select>
                            </div>
                        </div>

                        <!-- Nội dung -->
                        <div class="mb-4">
                            <label for="content" class="form-label fw-semibold">Nội dung</label>
                            <textarea name="content"  id="content" class="form-control ckeditor" rows="10">{{ $articles->content }}</textarea>
                        </div>

                        <!-- Tags -->
                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">Tags</label>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>ID</th>
                                            <th>Tên Tag</th>
                                            <th class="text-center">Chọn</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tags as $index => $tag)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $tag->id }}</td>
                                                <td class="text-start ps-4">{{ $tag->name }}</td>
                                                <td class="text-center">
                                                    <div class="form-check d-flex justify-content-center">
                                                        <input class="form-check-input" 
                                                            type="checkbox"
                                                            name="tag_id[]" 
                                                            value="{{ $tag->id }}" 
                                                            id="tag{{ $tag->id }}"
                                                            {{ $articles->tags->contains($tag->id) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-primary">Lưu</button>
                            <a href="{{ route('articles.index') }}" class="btn btn-secondary ms-2">Hủy</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->

</main>
@endsection
