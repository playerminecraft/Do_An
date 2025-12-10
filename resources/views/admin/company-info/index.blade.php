@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Thông tin công ty</h3>
                <div class="card-tools">
                    <a href="{{ route('company-info.edit') }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Thông tin liên hệ</h5>
                        <table class="table table-bordered">
                            <tr>
                                <td width="30%"><strong>Email:</strong></td>
                                <td>{{ $companyInfo->email ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Điện thoại:</strong></td>
                                <td>{{ $companyInfo->phone ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Địa chỉ:</strong></td>
                                <td>{{ $companyInfo->address ?? 'Chưa cập nhật' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Mạng xã hội</h5>
                        <table class="table table-bordered">
                            <tr>
                                <td width="30%"><strong>Facebook:</strong></td>
                                <td>{{ $companyInfo->facebook_url ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Zalo:</strong></td>
                                <td>{{ $companyInfo->zalo_url ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td><strong>YouTube:</strong></td>
                                <td>{{ $companyInfo->youtube_url ?? 'Chưa cập nhật' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($companyInfo->working_hours)
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Giờ làm việc</h5>
                        <div class="alert alert-info">
                            {{ $companyInfo->working_hours }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection