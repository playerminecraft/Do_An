@php
    $total = $order->orderDetails->sum(function ($item) {
        return $item->quantity * $item->product->price;
    });
@endphp

<body>
    <h2>Xin chào {{ $order->name }},</h2>

    <p>Cảm ơn bạn đã đặt hàng tại cửa hàng của chúng tôi.</p>

    <h3>Thông tin đơn hàng</h3>
    <ul>
        <li><strong>Mã đơn hàng:</strong> DH{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</li>
        <li><strong>Tổng tiền:</strong> {{ number_format($total, 0, ',', '.') }} VNĐ</li>
        <li><strong>Phương thức thanh toán:</strong> {{ strtoupper($order->payment_method) }}</li>
    </ul>

    <h3>Sản phẩm đã đặt</h3>
    <ul>
        @foreach($order->orderDetails as $item)
            <li>
                {{ $item->product->product_name }}  
                (Số lượng: {{ $item->quantity }},  
                Giá: {{ number_format($item->product->price, 0, ',', '.') }} VNĐ)
            </li>
        @endforeach
    </ul>

    @if($order->payment_method === 'cod')
        <p>Bạn đã chọn hình thức <strong>COD (Thanh toán khi nhận hàng)</strong>.
        Vui lòng chuẩn bị số tiền tương ứng để thanh toán cho nhân viên giao hàng.</p>
    @else
        @if($bankAccount)
            <h3>Thông tin tài khoản ngân hàng</h3>
            <ul>
                <li><strong>Ngân hàng:</strong> {{ $bankAccount->bank_name }}</li>
                <li><strong>Số tài khoản:</strong> {{ $bankAccount->account_number }}</li>
                <li><strong>Chủ tài khoản:</strong> {{ $bankAccount->account_name }}</li>

                @if($bankAccount->branch)
                    <li><strong>Chi nhánh:</strong> {{ $bankAccount->branch }}</li>
                @endif
            </ul>

            @if($bankAccount->qr_code)
                <p>Quét mã QR để thanh toán nhanh:</p>
                <img src="{{ $message->embed(public_path($bankAccount->qr_code)) }}" 
                     alt="QR Code" style="max-width:200px;">
            @endif
        @endif
    @endif

    <p>Chúng tôi sẽ liên hệ với bạn để xác nhận và giao hàng sớm nhất.</p>

    <p>Trân trọng,<br>Đội ngũ hỗ trợ khách hàng</p>
</body>
