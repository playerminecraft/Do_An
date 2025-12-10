<!-- resources/views/sections/edit.blade.php -->

@extends('admin.layouts.admin')

@section('title')
    <title>Chỉnh sửa Section</title>
@endsection

@section('content')
<main class="app-main">
    <!--begin::App Content Header-->
    @include('admin.partials.content-header', [
        'name' => 'Quản lý Sections',
        'key'  => 'Chỉnh sửa Section'
    ])
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-primary text-white py-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-edit fa-lg me-3"></i>
                                <h5 class="card-title mb-0 fw-bold">Chỉnh sửa Section</h5>
                            </div>
                        </div>
                        
                        <div class="card-body p-5">
                            <form action="{{route('sections.update', ['page_id' => $page_id,'section_id' => $section_id])  }}" method="POST" class="row g-4" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Image Upload - Đặt lên đầu -->
                                <div class="col-12">
                                    <label for="image" class="form-label fw-semibold">
                                        <i class="fas fa-image me-2 text-primary"></i>Hình ảnh
                                    </label>
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <input class="form-control" type="file" id="image" name="image" accept="image/*">
                                        </div>
                                        <div class="col-md-6 text-center">
                                            @if(!empty($page_section->image))
                                                <img src="{{ asset($page_section->image) }}" 
                                                    alt="Ảnh hiện tại" 
                                                    class="img-thumbnail rounded shadow-sm"
                                                    style="max-width: 300px; height: auto;">
                                                <p class="text-muted small mt-2">Ảnh hiện tại</p>
                                            @else
                                                <div class="border rounded p-4 bg-light">
                                                    <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                                    <p class="text-muted mb-0">Chưa có ảnh</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Title -->
                                <div class="col-12">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="fas fa-heading me-2 text-primary"></i>Tiêu đề chính <span class="text-danger">*</span>
                                    </label>
                                    <textarea 
                                        class="form-control" 
                                        id="title" 
                                        name="title" 
                                        rows="3"
                                        required>{{ $page_section->title ?? '' }}</textarea>
                                </div>

                                <!-- Sub Title -->
                                <div class="col-12">
                                    <label for="sub_title" class="form-label fw-semibold">
                                        <i class="fas fa-subscript me-2 text-primary"></i>Tiêu đề phụ
                                    </label>
                                    <textarea 
                                        class="form-control" 
                                        id="sub_title" 
                                        name="sub_title" 
                                        rows="2">{{ $page_section->sub_title ?? '' }}</textarea>
                                </div>

                                <!-- Desc Title -->
                                <div class="col-12">
                                    <label for="desc_title" class="form-label fw-semibold">
                                        <i class="fas fa-align-left me-2 text-primary"></i>Mô tả ngắn
                                    </label>
                                    <textarea 
                                        class="form-control" 
                                        id="desc_title" 
                                        name="desc_title" 
                                        rows="2">{{ $page_section->desc_title ?? '' }}</textarea>
                                </div>

                                <!-- Content -->
                                <div class="col-12">
                                    <label for="content" class="form-label fw-semibold">
                                        <i class="fas fa-file-alt me-2 text-primary"></i>Nội dung <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="content" 
                                            id="content" 
                                            class="form-control" 
                                            rows="10"
                                            required>{{ $page_section->content ?? '' }}</textarea>
                                </div>

                                <!-- Buttons -->
                                <div class="col-12 mt-4 pt-4 border-top">
                                    <div class="d-flex gap-3 justify-content-end">
                                        <button type="submit" class="btn btn-success px-4 py-2 fw-semibold">
                                            <i class="fas fa-save me-2"></i>Cập nhật
                                        </button>
                                        <a href="{{ route('pages.index') }}" class="btn btn-outline-secondary px-4 py-2 fw-semibold">
                                            <i class="fas fa-arrow-left me-2"></i>Quay lại
                                        </a>
                                        <button type="reset" class="btn btn-outline-danger px-4 py-2 fw-semibold">
                                            <i class="fas fa-redo me-2"></i>Đặt lại
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
@endsection