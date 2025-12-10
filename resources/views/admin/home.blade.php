<!-- Stored in resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
       <title>Trang chủ Admin</title>
@endsection

@section('content')
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Bảng điều khiển</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Trang chủ</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Bảng điều khiển</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content Header-->

        <div class="app-content">
          <div class="container-fluid">

            <!-- Tiêu đề thống kê -->
            <div class="row mb-4">
              <div class="col-12">
                <div class="card shadow-sm border-0">
                  <div class="card-header bg-white border-bottom-0 py-3">
                    <h4 class="card-title mb-0 text-primary">
                      <i class="fas fa-chart-line me-2"></i>Báo cáo tổng quan
                    </h4>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cards thống kê -->
            <div class="row mb-5">
              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow-sm h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                          Tổng bài viết
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $articlesCount }}</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-newspaper fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow-sm h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                          Tổng sản phẩm
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $productsCount }}</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow-sm h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                          Tổng đơn hàng
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $ordersCount }}</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow-sm h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                          Tổng phản hồi khách hàng
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalFeedback }}</div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>

          <!-- Biểu đồ và thống kê chi tiết -->
          <div class="row">

            <!-- Đơn hàng theo trạng thái -->
            <div class="col-xl-6 col-lg-6 mb-4">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                  <h5 class="card-title mb-0 text-success">
                    <i class="fas fa-chart-pie me-2"></i>Đơn hàng theo trạng thái
                  </h5>
                </div>
                <div class="card-body">
                  <div class="chart-pie">
                    @foreach($ordersByStatus as $status)
                      @php
                          $statusText = [
                              'pending'   => 'Chờ xử lý',
                              'confirmed' => 'Đã xác nhận',
                              'cancelled' => 'Đã hủy',
                              'processing'           => 'Đang xử lý',
                              'shipping'             => 'Đang vận chuyển',
                              'waiting_confirmation' => 'Chờ khách xác nhận',
                          ][$status->status] ?? $status->status;
                      @endphp

                      <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <span class="text-dark">{{ $statusText }}</span>
                        <span class="badge bg-success rounded-pill">{{ $status->total }}</span>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>

            <!-- Bài viết theo danh mục -->
            <div class="col-xl-6 col-lg-6 mb-4">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                  <h5 class="card-title mb-0 text-primary">
                    <i class="fas fa-chart-bar me-2"></i>Bài viết theo danh mục
                  </h5>
                </div>
                <div class="card-body">
                  <div class="chart-bar">
                    @foreach($articlesByCategory as $cat)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                      <span class="text-dark">{{ $cat->name }}</span>
                      <span class="badge bg-primary rounded-pill">{{ $cat->total }}</span>
                    </div>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Thống kê phản hồi -->
          <div class="row mb-4">
            <div class="col-xl-12">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                  <h5 class="card-title mb-0 text-info">
                    <i class="fas fa-comment-dots me-2"></i>Thống kê phản hồi khách hàng
                  </h5>
                </div>
                <div class="card-body">

                  <div class="d-flex justify-content-between border-bottom py-2">
                    <span>Phản hồi bài viết</span>
                    <span class="badge bg-primary">{{ $articleComments }}</span>
                  </div>

                  <div class="d-flex justify-content-between border-bottom py-2">
                    <span>Phản hồi sản phẩm</span>
                    <span class="badge bg-success">{{ $productComments }}</span>
                  </div>

                  <div class="d-flex justify-content-between border-bottom py-2">
                    <span>Phản hồi dịch vụ thuê kho</span>
                    <span class="badge bg-warning">{{ $warehouseComments }}</span>
                  </div>

                  <div class="d-flex justify-content-between border-bottom py-2">
                    <span>Phản hồi từ form liên hệ</span>
                    <span class="badge bg-info">{{ $contactFeedback }}</span>
                  </div>

                </div>
              </div>
            </div>
          </div>
                    
            <!-- Quick Actions -->
            <div class="row mt-4">
              <div class="col-12">
                <div class="card shadow-sm border-0">
                  <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-info">
                      <i class="fas fa-bolt me-2"></i>Hành động nhanh
                    </h5>
                  </div>
                  <div class="card-body">
                    <div class="row">

                      <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('articles.create') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center py-3">
                          <i class="fas fa-plus-circle me-2"></i>
                          <span>Thêm bài viết</span>
                        </a>
                      </div>

                      <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('products.create') }}" class="btn btn-outline-success w-100 d-flex align-items-center justify-content-center py-3">
                          <i class="fas fa-box me-2"></i>
                          <span>Thêm sản phẩm</span>
                        </a>
                      </div>

                      <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-warning w-100 d-flex align-items-center justify-content-center py-3">
                          <i class="fas fa-shopping-cart me-2"></i>
                          <span>Quản lý đơn hàng</span>
                        </a>
                      </div>

                      <div class="col-md-3 col-sm-6 mb-3">
                        <a href="#" class="btn btn-outline-info w-100 d-flex align-items-center justify-content-center py-3">
                          <i class="fas fa-envelope me-2"></i>
                          <span>Quản lý liên hệ</span>
                        </a>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </main>
@endsection
