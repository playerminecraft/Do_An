<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Products;
use App\Models\GuestToken;
use App\Models\Cart;
use App\Mail\OrderMail;
use App\Models\BankAccount;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('company_name', 'like', "%{$keyword}%")
                ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('order_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('order_date', '<=', $request->to_date);
        }

        $orders = $query->orderBy('order_date', 'desc')->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $token  = $request->session()->get('guest_token');
        $guest  = GuestToken::where('token', $token)->first();
        $cart   = $guest ? $guest->cart()->with('items.product')->first() : null;
        return view('pages.orders.create', compact('cart'));
    }

    public function store(Request $request)
    {
        // --- VALIDATE INPUT ---
        $request->validate([
            'company_name'   => 'nullable|string|max:255',
            'contact_name'   => 'required|string|max:255',

            // Email đúng chuẩn RFC
            'customer_email' => 'required|email',

            // Số điện thoại Việt Nam: 10 số, bắt đầu bằng 0, không khoảng trắng
            'phone' => [
                'required',
                'regex:/^0\d{9}$/'
            ],

            'address'        => 'required|string|max:255',
            'note'           => 'nullable|string',
            'payment_method' => 'required|string'
        ], [
            'customer_email.email'  => 'Email không đúng định dạng.',
            'phone.regex'           => 'Số điện thoại không hợp lệ. Yêu cầu 10 số, bắt đầu bằng số 0 và không chứa khoảng trắng.',
            'contact_name.required' => 'Vui lòng nhập tên người liên hệ.',
            'address.required'      => 'Vui lòng nhập địa chỉ.',
        ]);


        // --- CHECK SESSION TOKEN ---
        $token = $request->session()->get('guest_token');
        $guest = GuestToken::where('token', $token)->first();

        if (!$guest) {
            return back()->with('error', 'Không tìm thấy phiên khách hàng.');
        }

        // --- GET CART ---
        $cart = $guest->cart()->with('items.product')->first();
        if (!$cart || $cart->items->isEmpty()) {
            return back()->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        // --- DETERMINE STATUS ---
        $status = $request->payment_method === 'banking'
            ? 'waiting_payment'
            : 'waiting_confirmation';

        // --- CREATE ORDER ---
        $order = Order::create([
            'token_id'       => $guest->id,
            'company_name'   => $request->company_name,
            'contact_name'   => $request->contact_name,
            'email'          => $request->customer_email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'order_date'     => now(),
            'status'         => $status,
            'note'           => $request->note,
            'payment_method' => $request->payment_method,
        ]);

        // --- CREATE ORDER ITEMS ---
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product->id,
                'quantity'   => $item->quantity,
            ]);
        }

        // --- SEND MAIL ---
        $bankAccount = BankAccount::first(); // hoặc lấy theo logic của em
        Mail::to($order->email)->send(new OrderMail($order, $bankAccount));

        // --- CLEAR CART ---
        $cart->items()->delete();

        // --- REDIRECT ---
        return redirect()->route('orders.show', $order->id)
                        ->with('success', 'Đơn hàng đã được tạo và email đã gửi.');
    }



    public function cancel($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status === 'pending') {
            $order->status = 'cancelled';
            $order->save();
        }

        return view('pages.orders.index');
    }

    public function show($id)
    {
        $order = Order::with('orderDetails.product')->findOrFail($id);
        return view('pages.orders.show', compact('order'));
    }


    public function details($id)
    {
        $order = Order::with(['orderDetails.product', 'guestToken'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }


    public function search(){
        return view('pages.orders.index');
    }

    public function lookup(Request $request)
    {
        $orderCode = $request->input('order_code');
       
            // Chỉ xử lý khi mã chứa "DH"
        if (!str_contains($orderCode, 'DH')) {
            return view('pages.orders.index', [
                'orders' => collect([])  // trả về rỗng
            ]);
        }

        $id = (int) filter_var($orderCode, FILTER_SANITIZE_NUMBER_INT);

        $orders = Order::where('id', $id)
            ->with('orderDetails.product')   
            ->get();

        return view('pages.orders.index', compact('orders'));
    }

    public function confirm($id)
    {
        $order = Order::findOrFail($id);


        if ($order->status === 'pending') {
            $order->status = 'confirmed';
            $order->save();
        }

        return back()->with('success', 'Đã xác nhận đơn hàng.');
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'company_name'    => $request->company_name,
            'contact_name'    => $request->contact_name,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'address'         => $request->address,
            'note'            => $request->note,
            'status'          => $request->status,
            'payment_status'  => $request->payment_status, 
        ]);

        return redirect()->route('orders.index')
                        ->with('success', 'Cập nhật đơn hàng thành công!');
    }


}
