<!-- Stored in resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
       <title>Danh mục bài viết</title>
@endsection

@section('content')
      <main class="app-main">
        <!--begin::App Content Header-->
        @include('admin.partials.content-header',['name'=>'Quản lý danh mục bài viết','key'=>'Chỉnh sửa danh mục'])
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Form-->
             <form action="{{ route('article-categories.update',['id' => $article_categories->id ]) }}" method="POST">
              @csrf
                <div class="mb-3 col-3">
                  <label for="name" class="form-label">Tên danh mục</label>
                  <input type="text" class="form-control" id="article-categories" aria-describedby="article-categories" name="name" value="{{ $article_categories->name }}">
                </div>
                <button type="submit" class="btn btn-primary">Lưu</button>
              </form>
                <!--end::Form-->
              </div>

            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
@endsection