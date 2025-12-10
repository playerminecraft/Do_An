<!-- Stored in resources/views/child.blade.php -->

@extends('layouts.admin')

@section('title')
       <title>Bình luận</title>
@endsection

@section('content')
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-12">
                <a href="{{ route('comments.index') }}" class="btn btn-primary mb-3">Trở về</a>
              </div>
              <div class="col-12">
                <table class="table align-middle">
                  <thead>
                    <tr>
                      <th class="bg-primary text-light" >#</th>
                      <th class="bg-primary text-light" >ID</th>
                      <th class="bg-primary text-light" >Tên người bình luận</th>
                      <th class="bg-primary text-light" >Email</th>
                      <th class="bg-primary text-light" >Ngày bình luận</th>
                      <th class="bg-primary text-light" >Tiêu đề bài viết</th>
                       <th class="bg-primary text-light" >Ẩn hiện bình luận</th>
                      <th class="bg-primary text-light" >Thao tác</th>
                      <th class="bg-primary text-light" style="width=20%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($comments as $index => $comments)
                        <tr>
                          <th scope="row" >{{ $index + 1 }}</th>
                          <td>{{ $comments->id }}</td>
                          <td >{{ $comments->name }}</td>
                          <td >{{ $comments->email }}</td>
                          <td >{{ $comments->create_at }}</td>
                          <td>{{ $comments->article->title }}</td>
                      <td>
                        <div class="form-check form-switch d-flex align-items-center justify-content-center ">
                          {{-- <input class="form-check-input" type="checkbox" id="switchOne" checked="" wire:model.live="isActive"> --}}
                          {{-- <input id="checkbox" class="form-check-input" type="checkbox" wire:click="toggle" {{ $comments->is_actived ? 'checked' : '' }}> --}}
                          <input type="checkbox"  class="toggle-active form-check-input"  data-id="{{ $comments->id }}"  data-url="{{ route('comments.active', ['id' => $comments->id]) }}" {{ $comments->is_approved ? 'checked' : '' }}>
                        </div>
                      </td>
                          <td>
                            <a href="{{ route('comments.detail',['id' => $comments->id ]) }}" class="btn btn-primary">Chi tiết</a>
                          </td>
                          <td>
                            <a href="{{ route('comments.delete',['id' => $comments->id ]) }}"class="btn btn-danger">Xóa</a>
                          </td>
                        </tr>
                      @endforeach    
                      </tbody>
                </table>
              </div>
              <!--end::Col-->
            </div>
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