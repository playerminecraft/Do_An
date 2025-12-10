<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use Illuminate\Http\Request;

class ContactCommentsController extends Controller
{   
    // Người dùng gửi yêu cầu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email|max:100',
            'phone'  => 'nullable|string|max:20',
            'detail' => 'required|string|max:1000',
        ]);

        ContactRequest::create([
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'phone'  => $validated['phone'] ?? null,
            'detail' => $validated['detail'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Yêu cầu của bạn đã được gửi!');
    }

    // Admin xem danh sách
    public function index()
    {
        $items = ContactRequest::latest()->paginate(10);
        return view('admin.comments.contact.index', compact('items'));
    }

    // Admin xem chi tiết
    public function detail($id)
    {
        $item = ContactRequest::findOrFail($id);
        return view('admin.comments.contact.detail', compact('item'));
    }

    // Admin chuyển trạng thái pending <-> replied
    public function active($id)
    {
        $item = ContactRequest::findOrFail($id);
        $item->status = $item->status === 'pending' ? 'replied' : 'pending';
        $item->save();

        return back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    // Xóa liên hệ
    public function delete($id)
    {
        ContactRequest::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa liên hệ!');
    }
}
