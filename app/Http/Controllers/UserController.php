<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserType;
use App\Models\Role;
use App\Models\Functions;

use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Decentralization;

class UserController extends Controller
{
    public function showLogin()
    {
        return view('pages/login/login');
    }

    public function login(Request $request)
    {
        $user = User::where('name', $request->name)->first();


        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Sai tài khoản hoặc mật khẩu']);
        }

        $userFull = User::buildFullUser($user->id);
        session(['userFull' => $userFull]);

        return Decentralization::handleLoginRedirect($userFull);
    }
        public function userTypesIndex()
    {
        $userTypes = UserType::paginate(10);
        return view('admin.user_types.index', compact('userTypes'));
    }

    // Form thêm mới chức danh
    public function userTypesCreate()
    {
        return view('admin.user_types.create');
    }

    // Lưu chức danh mới
    public function userTypesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'descriptions' => 'nullable|string',
        ]);

        UserType::create($request->only('name', 'descriptions'));

        return redirect()->route('user_types.index')->with('success', 'Thêm chức danh thành công');
    }

    // Form sửa chức danh
    public function userTypesEdit($id)
    {
        $userType = UserType::findOrFail($id);
        return view('admin.user_types.edit', compact('userType'));
    }

    // Cập nhật chức danh
    public function userTypesUpdate(Request $request, $id)
    {
        $userType = UserType::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'descriptions' => 'nullable|string',
        ]);

        $userType->update($request->only('name', 'descriptions'));

        return redirect()->route('user_types.index')->with('success', 'Cập nhật chức danh thành công');
    }

    // Xóa chức danh
    public function userTypesDestroy($id)
    {
        $userType = UserType::findOrFail($id);
        $userType->delete();

        return redirect()->route('user_types.index')->with('success', 'Xóa chức danh thành công');
    }

public function rolesList()
{
    // Lấy danh sách loại người dùng kèm roles và function
    $userTypes = UserType::with(['roles.function'])->paginate(10);
    return view('admin.roles.index', compact('userTypes'));
}

public function rolesEditForm($id)
{
    $userType = UserType::with('roles')->findOrFail($id);
    $functions = Functions::all();
    return view('admin.roles.edit', compact('userType', 'functions'));
}

public function rolesUpdateData(Request $request, $id)
{
    // Tìm loại người dùng theo ID
    $userType = UserType::findOrFail($id);

    // Validate: mảng functions, mỗi phần tử phải tồn tại trong bảng functions
    $request->validate([
        'functions'   => 'array',
        'functions.*' => 'exists:functions,id',
    ]);

    // Xóa hết roles cũ của UserType
    $userType->roles()->delete();

    // Nếu có quyền được chọn thì tạo lại roles mới
    if (!empty($request->functions)) {
        foreach ($request->functions as $functionId) {
            Role::create([
                'user_type_id' => $userType->id,
                'functions_id' => (int) $functionId, // ép kiểu int cho chắc chắn
            ]);
        }
    }

    return redirect()->route('roles.index')->with('success', 'Cập nhật quyền thành công');
}

    public function usersIndex()
    {
        $users = User::with('userType')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // Form thêm mới
    public function usersCreate()
    {
        $userTypes = UserType::all();
        return view('admin.users.create', compact('userTypes'));
    }

    // Lưu người dùng mới
    public function usersStore(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:user,email',
            'password'     => 'required|string|min:6',
            'user_type_id' => 'required|exists:user_type,id',
        ]);

        User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => bcrypt($request->password),
            'user_type_id' => $request->user_type_id,
        ]);

        return redirect()->route('users.index')->with('success', 'Thêm người dùng thành công');
    }

    // Form sửa
    public function usersEdit($id)
    {
        $user = User::findOrFail($id);
        $userTypes = UserType::all();
        return view('admin.users.edit', compact('user', 'userTypes'));
    }

    // Cập nhật
    public function usersUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:user,email,' . $user->id,
            'user_type_id' => 'required|exists:user_type,id',
        ]);

        $user->update([
            'name'         => $request->name,
            'email'        => $request->email,
            'user_type_id' => $request->user_type_id,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => bcrypt($request->password)]);
        }

        return redirect()->route('users.index')->with('success', 'Cập nhật người dùng thành công');
    }

    // Xóa
    public function usersDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Xóa người dùng thành công');
    }
}
