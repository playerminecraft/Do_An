<!-- Stored in resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
       <title>Loại kho</title>
@endsection

@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        @include('admin.partials.content-header',['name'=>'Trang chủ','key'=>'Quản lý loại kho'])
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
                <a href="{{ route('warehouse_categories.create') }}" class="btn btn-primary ">Thêm loại kho mới</a>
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
                      <th class="bg-primary text-light" style="width=60%">Tên loại kho</th>
                      <th class="bg-primary text-light" style="width=20%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($warehouse_categories as $index => $warehouse_category)
                    <tr>
                      <th scope="row">{{ $index + 1 }}</th>
                      <td>{{ $warehouse_category->id }}</td>
                      <td>{{ $warehouse_category->name }}</td>
                      <td>
                        <a href="{{ route('warehouse_categories.edit',['id' => $warehouse_category->id ]) }}" class="btn btn-success">Sửa</a>
                        <a href="{{ route('warehouse_categories.delete',['id' => $warehouse_category->id ]) }}"class="btn btn-danger">Xóa</a>
                      </td>
                    </tr>
                    @endforeach                   
                  </tbody>
                </table>
                <!--end::Table -->
              </div>
              <!--end::Col-->
              <div class="col-12">
                {{ $warehouse_categories->links() }}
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