@extends('admin.layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Chỉnh sửa thông tin công ty</h3>
                <div class="card-tools">
                    <a href="{{ route('company-info.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>
            <form action="{{ route('company-info.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Thông tin liên hệ</h5>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="{{ old('email', $companyInfo->email) }}"
                                       placeholder="contact@example.com">
                            </div>
                            <div class="form-group">
                                <label>Điện thoại</label>
                                <input type="text" name="phone" class="form-control" 
                                       value="{{ old('phone', $companyInfo->phone) }}"
                                       placeholder="0123 456 789">
                            </div>
                            <div class="form-group">
                                <label>Địa chỉ</label>
                                <textarea name="address" class="form-control" rows="3"
                                          placeholder="Hải Phòng, Việt Nam">{{ old('address', $companyInfo->address) }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Mạng xã hội</h5>
                            <div class="form-group">
                                <label>Facebook URL</label>
                                <input type="url" name="facebook_url" class="form-control" 
                                       value="{{ old('facebook_url', $companyInfo->facebook_url )}}"
                                       placeholder="https://facebook.com/yourpage">
                            </div>
                            <div class="form-group">
                                <label>Zalo URL</label>
                                <input type="url" name="zalo_url" class="form-control" 
                                       value="{{ old('zalo_url', $companyInfo->zalo_url) }}"
                                       placeholder="https://zalo.me/yourzalo">
                            </div>
                            <div class="form-group">
                                <label>YouTube URL</label>
                                <input type="url" name="youtube_url" class="form-control" 
                                       value="{{ old('youtube_url', $companyInfo->youtube_url) }}"
                                       placeholder="https://youtube.com/yourchannel">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Giờ làm việc</label>
                                <textarea name="working_hours" class="form-control" rows="3"
                                          placeholder="Thứ 2 - Thứ 6: 8h00 - 17h00">{{ old('working_hours', $companyInfo->working_hours) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Cập nhật thông tin</button>
                    <a href="{{ route('company-info.index') }}" class="btn btn-default">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection