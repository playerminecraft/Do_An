<?php

namespace App\Http\Controllers;
use App\Models\Articles;
use App\Models\ArticleComments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticleCommentsController extends Controller
{
    public function index()
    {
        $items = ArticleComments::with('article.category')
            ->whereHas('article.category', function ($q) {
                $q->where('name', '!=', 'Dịch vụ thuê kho');   // NGƯỢC LẠI
            })
            ->latest()
            ->paginate(10);

        return view('admin.comments.articles.index', compact('items'))
            ->with('type', 'article');
    }


    public function detail($id)
    {
        $item = ArticleComments::with('article.category')->findOrFail($id);

        return view('admin.comments.articles.detail', compact('item'))
               ->with('type', 'article');
    }

    public function active($id)
    {
        $item = ArticleComments::findOrFail($id);
        $item->status = $item->status === 'pending' ? 'approved' : 'pending';
        $item->save();

        return back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function delete($id)
    {
        ArticleComments::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa bình luận!');
    }

    public function warehouse()
    {
        $items = ArticleComments::with('article.category')
            ->whereHas('article.category', function ($q) {
                $q->where('name', 'Dịch vụ thuê kho');
            })
            ->latest()
            ->paginate(10);

        return view('admin.comments.warehouse.index', compact('items'))
               ->with('type', 'warehouse');
    }

    public function warehouseDetail($id)
    {
        $item = ArticleComments::with('article.category')->findOrFail($id);

        return view('admin.comments.warehouse.detail', compact('item'))
               ->with('type', 'warehouse');
    }

    public function warehouseActive($id)
    {
        $item = ArticleComments::findOrFail($id);
        $item->status = $item->status === 'pending' ? 'approved' : 'pending';
        $item->save();

        return back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function warehouseDelete($id)
    {
        ArticleComments::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa bình luận!');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'name'       => 'required',
            'email'      => 'required|email',
            'phone'      => 'nullable',
            'detail'     => 'nullable',
        ]);

        ArticleComments::create($validated + ['status' => 'pending']);

        return back()->with('success', 'Đã gửi bình luận bài viết');
    }
}

