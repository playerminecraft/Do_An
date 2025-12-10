@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Danh sách tài khoản ngân hàng</h3>
                <div class="card-tools">
                    <a href="{{ route('bank-accounts.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Thêm tài khoản
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Ngân hàng</th>
                            <th>Số tài khoản</th>
                            <th>Chủ tài khoản</th>
                            <th>Chi nhánh</th>
                            <th>QR Code</th>
                            <th>Trạng thái</th>
                            <th width="150">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bankAccounts as $bank)
                        <tr>
                            <td>{{ $bank->bank_name }}</td>
                            <td>{{ $bank->account_number }}</td>
                            <td>{{ $bank->account_name }}</td>
                            <td>{{ $bank->branch ?? '---' }}</td>
                            <td>
                                @if($bank->qr_code)
                                    <img src="{{ asset($bank->qr_code) }}" alt="QR" style="max-height:60px;">
                                @else
                                    ---
                                @endif
                            </td>
                            <td>
                                @if($bank->active)
                                    <span class="badge bg-success">Hiển thị</span>
                                @else
                                    <span class="badge bg-secondary">Ẩn</span>
                                @endif
                            </td>
                            <td>
                                 <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('bank-accounts.show',['id' => $bank->id ]) }}" 
                                        class="btn btn-sm btn-primary px-3">Chi tiết</a>
                                        <a href="{{ route('bank-accounts.edit',['id' => $bank->id ]) }}" 
                                        class="btn btn-sm btn-success px-3">Sửa</a>
                                        <form action="{{ route('bank-accounts.destroy', ['id' => $bank->id]) }}" 
                                            method="POST" 
                                            onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản này?')"
                                            style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger px-3">Xóa</button>
                                        </form>

                                    </div>
                                </td>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
