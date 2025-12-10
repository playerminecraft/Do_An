<!-- Stored in resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
       <title>Danh mục bài viết</title>
@endsection

@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        @include('admin.partials.content-header',['name'=>'Trang chủ','key'=>'Quản lý danh mục bài viết'])
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-12 mb-3">
                <!--begin::Add_btn-->
                <a href="{{ route('article-categories.create') }}" class="btn btn-primary ">Thêm danh mục mới</a>
                <!--end::Add_btn-->
              </div>
              <!--end::Col-->
              <div class="col-12">
              <!--begin::Table -->
                 <table class="table text-center">
                  <thead>
                    <tr>
                      <th class="bg-primary text-light" style="width=10%">#</th>
                      <th class="bg-primary text-light" style="width=10%">ID</th>
                      <th class="bg-primary text-light" style="width=60%">Tên danh mục</th>
                      <th class="bg-primary text-light" style="width=20%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($article_categories as $index => $article_category)
                    <tr>
                      <th scope="row">{{ $index + 1 }}</th>
                      <td>{{ $article_category->id }}</td>
                      <td>{{ $article_category->name }}</td>
                      <td>
                      @php
                          $blockedCategories = ['Dịch vụ thuê kho', 'Giới thiệu công ty'];
                          $isBlocked = in_array($article_category->name, $blockedCategories);
                      @endphp

                      @if(!$isBlocked)
                          <a href="{{ route('article-categories.edit', ['id' => $article_category->id]) }}" 
                            class="btn btn-success">Sửa</a>

                          <a href="{{ route('article-categories.delete', ['id' => $article_category->id]) }}" 
                            class="btn btn-danger"
                            onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                            Xóa
                          </a>
                      @endif
                  </td>

                    </tr>
                    @endforeach                   
                  </tbody>
                </table>
                <!--end::Table -->
              </div>
              <!--end::Col-->
              <div class="col-12">
                {{ $article_categories->links() }}
              </div>
            </div>
            <!--end::Row-->
            <!--end::Row-->
            <!--begin::Row-->
            <div class="row">
          
            </div>
            <!-- /.row (main row) -->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
@endsection