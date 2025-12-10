<!-- Stored in resources/views/child.blade.php -->

@extends('layouts.admin')

@section('title')
       <title>Bài viết</title>
@endsection

@section('content')
      <main class="app-main">
        <!--begin::App Content Header-->
        @include('partials.content-header',['name'=>'Trang chủ','key'=>'Quản lý bài viết'])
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
                <a href="{{ route('comments.index') }}" class="btn btn-primary ">Trở về</a>
                <!--end::Add_btn-->
              </div>
              <!--end::Col-->
              <div class="col-10">
                <div class="mb-3">
                   <p><strong>Tên người bình luận :</strong>  {{ $comments->name }}</p>
                </div>
                <div class="mb-3">
                   <p><strong>Email :</strong>  {{ $comments->email }}</p>
                </div>
                <div class="mb-3">
                   <p><strong>Ngày bình luận :</strong>  {{ $comments->create_at }}</p>
                </div>
                <div class="mb-3">
                   <p><strong>Nội dung bình luận :</strong> </p>
                   {{ $comments->text }}
                </div>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
@endsection