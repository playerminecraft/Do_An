@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Chỉnh sửa tài khoản ngân hàng</h3>
                <div class="card-tools">
                    <a href="{{ route('bank-accounts.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>
            <form action="{{ route('bank-accounts.update', $bankAccount->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Ngân hàng</label>
                        <input type="text" name="bank_name" class="form-control"
                               value="{{ old('bank_name', $bankAccount->bank_name) }}">
                    </div>
                    <div class="form-group">
                        <label>Số tài khoản</label>
                        <input type="text" name="account_number" class="form-control"
                               value="{{ old('account_number', $bankAccount->account_number) }}">
                    </div>
                    <div class="form-group">
                        <label>Chủ tài khoản</label>
                        <input type="text" name="account_name" class="form-control"
                               value="{{ old('account_name', $bankAccount->account_name) }}">
                    </div>
                    <div class="form-group">
                        <label>Chi nhánh</label>
                        <input type="text" name="branch" class="form-control"
                               value="{{ old('branch', $bankAccount->branch) }}">
                    </div>
                    <div class="form-group">
                        <label>QR Code</label>
                        <input type="file" name="qr_code" class="form-control">
                        @if($bankAccount->qr_code)
                            <img src="{{ asset($bankAccount->qr_code) }}" alt="QR" style="max-height:100px;" class="mt-2">
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="active" class="form-control">
                            <option value="1" @selected($bankAccount->active)>Hiển thị</option>
                            <option value="0" @selected(!$bankAccount->active)>Ẩn</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Cập nhật</button>
                    <a href="{{ route('bank-accounts.index') }}" class="btn btn-default">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
