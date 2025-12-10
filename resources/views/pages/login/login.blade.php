@extends('pages.layouts.page')

@section('content')

@include('pages.partials.breadcrumb',['name'=>'Trang chủ','key'=>'Đăng nhập'])

<div class="row justify-content-md-center my-5">
    <div class="col-lg-7 col-md-12">
        <div class="page-login account-box-shadow p-4 bg-light rounded">
            <div id="login" class="row">
                <div class="col-lg-12 col-md-12 account-content order-lg-last order-md-last order-sm-first order-first">
                    
                    {{-- Tiêu đề --}}
                    <ul class="auth-block__menu-list mb-4">
                        <li class="active">
                            <a href="#" title="Đăng nhập" class="fw-bold fs-5 text-dark">Đăng nhập</a>
                        </li>
                    </ul>

                    {{-- Thông báo --}}
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    {{-- Form đăng nhập --}}
                    <div id="nd-login">
                        <form method="POST" action="{{ route('user.login') }}" id="customer_login" accept-charset="UTF-8" class="needs-validation" novalidate>
                            @csrf
                            <div class="form-signup clearfix">
                                <fieldset class="form-group mb-3">
                                    <label for="customer_name">Tên đăng nhập <span class="text-danger">*</span></label>
                                    <input autocomplete="off" placeholder="Nhập tên đăng nhập"
                                           type="text" class="form-control form-control-lg"
                                           name="name" id="customer_name" required>
                                </fieldset>

                                <fieldset class="form-group mb-4">
                                    <label for="customer_password">Mật khẩu <span class="text-danger">*</span></label>
                                    <input autocomplete="off" placeholder="Nhập mật khẩu"
                                           type="password" class="form-control form-control-lg"
                                           name="password" id="customer_password" required>
                                </fieldset>

                                <div class="text-center mt-4">
                                    <button class="btn btn-primary btn-lg px-4" type="submit">
                                        Đăng nhập
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    {{-- /Form đăng nhập --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
