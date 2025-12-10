<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\UserType;

class Decentralization extends Controller
{
    /**
     * Sau khi login, lấy quyền theo user_type và truyền vào view
     */
    public static function handleLoginRedirect($userFull)
    {
        if ($userFull->isEmpty()) {
            return redirect()->route('login');
        }

        $user = $userFull->first();
        $userTypeId = $user->user_type_id;

        // Lấy user type kèm roles
        $userType = UserType::with('roles.function')->find($userTypeId);

        $functionNames = $userType->roles->map(function ($role) {
            return optional($role->function)->name;
        })->filter()->unique();

        session([
            'currentUser'   => $user,
            'userFunctions' => $functionNames
        ]);

        // -------------------------
        // THỐNG KÊ CHÍNH
        // -------------------------
        $articlesCount = DB::table('articles')->count();
        $productsCount = DB::table('products')->count();
        $ordersCount   = DB::table('orders')->count();

        $ordersByStatus = DB::table('orders')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $articlesByCategory = DB::table('articles')
            ->join('article_categories', 'articles.category_id', '=', 'article_categories.id')
            ->select('article_categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('article_categories.name')
            ->get();

        // -------------------------
        // THỐNG KÊ PHẢN HỒI
        // -------------------------
        $contactFeedback  = DB::table('contact_requests')->count();
        $productComments  = DB::table('product_comments')->count();
        $articleComments  = DB::table('articles_comments')
                                ->join('articles', 'articles_comments.article_id', '=', 'articles.id')
                                ->join('article_categories', 'articles.category_id', '=', 'article_categories.id')
                                ->where('article_categories.name', '!=', 'Dịch vụ thuê kho')
                                ->count();

        $warehouseComments = DB::table('articles_comments')
                                ->join('articles', 'articles_comments.article_id', '=', 'articles.id')
                                ->join('article_categories', 'articles.category_id', '=', 'article_categories.id')
                                ->where('article_categories.name', '=', 'Dịch vụ thuê kho')
                                ->count();

        $totalFeedback = $contactFeedback + $articleComments + $productComments + $warehouseComments;

        return view('admin.home', [
            'user'                 => $user,
            'articlesCount'        => $articlesCount,
            'productsCount'        => $productsCount,
            'ordersCount'          => $ordersCount,
            'ordersByStatus'       => $ordersByStatus,
            'articlesByCategory'   => $articlesByCategory,

            // Thống kê phản hồi
            'totalFeedback'        => $totalFeedback,
            'articleComments'      => $articleComments,
            'productComments'      => $productComments,
            'warehouseComments'    => $warehouseComments,
            'contactFeedback'      => $contactFeedback,
        ]);
    }


    /**
     * Kiểm tra quyền theo tên (dùng session)
     */
    public static function hasPermission(string $functionName): bool
    {
        $userFunctions = session('userFunctions', collect());
        return $userFunctions->contains($functionName);
    }
}
