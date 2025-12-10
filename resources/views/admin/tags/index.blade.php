<!-- Stored in resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
       <title>Danh mục bài viết</title>
@endsection

@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        @include('admin.partials.content-header',['name'=>'Trang chủ','key'=>'Quản lý tags'])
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
                <a href="{{ route('tags.create') }}" class="btn btn-primary ">Thêm tag mới</a>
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
                    @foreach ($tags as $index => $tag)
                    <tr>
                      <th scope="row">{{ $index + 1 }}</th>
                      <td>{{ $tag->id }}</td>
                      <td>{{ $tag->name }}</td>
                      <td>
                        <a href="{{ route('tags.edit',['id' => $tag->id ]) }}" class="btn btn-success">Sửa</a>
                        <a href="{{ route('tags.delete',['id' => $tag->id ]) }}"class="btn btn-danger">Xóa</a>
                      </td>
                    </tr>
                    @endforeach                   
                  </tbody>
                </table>
                <!--end::Table -->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
            <!--end::Row-->
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">              
                {{ $tags->links() }} 
              </div>        
            </div>
            <!-- /.row (main row) -->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
@endsection