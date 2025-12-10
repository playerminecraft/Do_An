<?php

namespace App\Http\Controllers;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
        // Danh sách tài khoản ngân hàng
    public function index()
    { 
        $bankAccounts = BankAccount::all();
        return view('admin.bank-accounts.index', compact('bankAccounts'));
    }

    // Form tạo mới
    public function create()
    {
        return view('admin.bank-accounts.create');
    }

    // Lưu tài khoản mới
    public function store(Request $request)
    {
        $request->validate([
            'bank_name'      => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_name'   => 'required|string|max:255',
            'branch'         => 'nullable|string|max:255',
            'qr_code'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'active'         => 'nullable|boolean',
        ]);

        $data = $request->all();

        // Upload QR code nếu có
        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('bank_qr', $fileName, 'public');
            $data['qr_code'] = '/storage/' . $path;
        }

        BankAccount::create($data);

        return redirect()->route('bank-accounts.index')
            ->with('success', 'Thêm tài khoản ngân hàng thành công!');
    }

    // Form chỉnh sửa
    public function edit($id)
    {
        $bankAccount = BankAccount::findOrFail($id);
        return view('admin.bank-accounts.edit', compact('bankAccount'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'bank_name'      => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_name'   => 'required|string|max:255',
            'branch'         => 'nullable|string|max:255',
            'qr_code'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'active'         => 'nullable|boolean',
        ]);

        $bankAccount = BankAccount::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('bank_qr', $fileName, 'public');
            $data['qr_code'] = '/storage/' . $path;
        }

        $bankAccount->update($data);

        return redirect()->route('bank-accounts.index')
            ->with('success', 'Cập nhật tài khoản ngân hàng thành công!');
    }

    // Xóa
    public function destroy($id)
    {
        $bankAccount = BankAccount::findOrFail($id);
        $bankAccount->delete();

        return redirect()->route('bank-accounts.index')
            ->with('success', 'Xóa tài khoản ngân hàng thành công!');
    }

    // Hiển thị chi tiết
    public function show($id)
    {
        $bankAccount = BankAccount::findOrFail($id);
   
        return view('admin.bank-accounts.show', compact('bankAccount'));
    }
}
