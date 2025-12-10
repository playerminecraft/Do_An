@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Chi tiết tài khoản ngân hàng</h3>
                <div class="card-tools">
                    <a href="{{ route('bank-accounts.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                    <a href="{{ route('bank-accounts.edit', $bankAccount->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <td width="30%"><strong>Ngân hàng:</strong></td>
                        <td>{{ $bankAccount->bank_name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Số tài khoản:</strong></td>
                        <td>{{ $bankAccount->account_number }}</td>
                    </tr>
                    <tr>
                        <td><strong>Chủ tài khoản:</strong></td>
                        <td>{{ $bankAccount->account_name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Chi nhánh:</strong></td>
                        <td>{{ $bankAccount->branch ?? '---' }}</td>
                    </tr>
                    <tr>
                        <td><strong>QR Code:</strong></td>
                        <td>
                            @if($bankAccount->qr_code)
                                <img src="{{ asset($bankAccount->qr_code) }}" alt="QR" style="max-height:150px;">
                            @else
                                ---
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Trạng thái:</strong></td>
                        <td>
                            @if($bankAccount->active)
                                <span class="badge bg-success">Hiển thị</span>
                            @else
                                <span class="badge bg-secondary">Ẩn</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
