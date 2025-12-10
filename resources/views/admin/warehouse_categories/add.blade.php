<!-- Stored in resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
       <title>Loại kho</title>
@endsection

@section('content')
      <main class="app-main">
        <!--begin::App Content Header-->
        @include('admin.partials.content-header',['name'=>'Quản lý loại kho','key'=>'Thêm loại kho mới'])
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Form-->
             <form action="{{ route('warehouse_categories.store') }}" method="POST">
              @csrf
                <div class="mb-3 col-3">
                  <label for="name" class="form-label">Tên loại kho</label>
                  <input type="text" class="form-control" id="warehouse_categories" aria-describedby="warehouse_categories" name="name">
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