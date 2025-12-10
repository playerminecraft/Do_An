@extends('admin.layouts.admin')

@section('content')
<div class="container py-4">
    <h3>Chỉnh sửa đơn hàng #DH{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</h3>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tên khách hàng</label>
            <input type="text" name="contact_name" class="form-control" value="{{ $order->contact_name }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $order->email }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="{{ $order->phone }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <textarea name="address" class="form-control">{{ $order->address }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" class="form-control">{{ $order->note }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái đơn hàng</label>
            <select name="status" class="form-select">
                <option value="waiting_confirmation" {{ $order->status == 'waiting_confirmation' ? 'selected' : '' }}>
                    Chờ xác nhận
                </option>
                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                    Đã xác nhận
                </option>
                <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>
                    Đang giao hàng
                </option>
                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                    Đã giao hàng
                </option>
                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                    Hoàn tất
                </option>
                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                    Hủy
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Trạng thái thanh toán</label>
            <select name="payment_status" class="form-select">
                <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>
                    Chưa thanh toán
                </option>
                @if($order->payment_method === 'banking')
                    <option value="waiting_transfer" {{ $order->payment_status == 'waiting_transfer' ? 'selected' : '' }}>
                        Chờ chuyển khoản
                    </option>
                @endif
                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>
                    Đã thanh toán
                </option>
            </select>
        </div>



        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
