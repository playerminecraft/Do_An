<?php

namespace App\Http\Controllers;
use App\Models\ArticleComments;
use App\Models\ProductsComments;
use App\Models\ContactRequest;

use Illuminate\Http\Request;

class CommentsController extends Controller
{
     public function store(Request $request, $type)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'detail' => 'nullable|string|max:500',
            'product_id' => 'sometimes|exists:products,id',
            'article_id' => 'sometimes|exists:articles,id',
        ]);

        switch ($type) {
            case 'contact':
                $item = ContactRequest::create($validated);
                break;
            case 'product':
                case 'product':
                    $item = ProductsComments::create([
                        'products_id' => $validated['product_id'], // <--- phải truyền vào đây
                        'name'        => $validated['name'],
                        'email'       => $validated['email'],
                        'phone'       => $validated['phone'] ?? null,
                        'detail'      => $validated['detail'] ?? null,
                        'status'      => 'pending',
                    ]);
                    break;

                break;
            case 'article':
                $item = ArticleComments::create([
                    'article_id' => $validated['article_id'],
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'detail' => $validated['detail'] ?? null,
                    'status' => 'pending',
                ]);
                break;
           default:
            return redirect()->back()->with('error', 'Loại không hợp lệ');
    }

    return redirect()->back()->with('success', 'Bình luận của bạn đã được gửi!');
    }

    public function index($type)
{
    switch ($type) {

        case 'contact':
            $items = ContactRequest::latest()->paginate(10);
            break;

        case 'product':
            $items = ProductsComments::with('product')   // load quan hệ product
                        ->latest()
                        ->paginate(10);
            break;

        case 'article':
            $items = ArticleComments::with(['article.category', 'article.comments'])
                        ->latest()
                        ->paginate(10);
            break;

        case 'warehouse':   // giống “article” nhưng có filter
            $items = ArticleComments::with(['article.category', 'article.comments'])
                        ->whereHas('article.category', function ($q) {
                            $q->where('name', 'Dịch vụ thuê kho');
                        })
                        ->latest()
                        ->paginate(10);
            break;

        default:
            return redirect()->back()->with('error', 'Loại không hợp lệ');
    }

    return view('admin.comments.index', compact('items','type'));
}

    public function contacted($type)
{
    switch ($type) {
        case 'contact':
            // Lấy tất cả liên hệ đã phản hồi
            $items = ContactRequest::where('status', 'replied')->latest()->paginate(10);
            break;

        case 'product':
            $items = ProductsComments::where('status', 'replied')->latest()->paginate(10);
            break;

        case 'article':
            $items = ArticleComments::where('status', 'replied')->latest()->paginate(10);
            break;

        default:
            return redirect()->back()->with('error', 'Loại không hợp lệ');
    }

    return view('comments.index', compact('items', 'type'));
}

    public function detail($id)
    {
        $type = request()->get('type'); 

        switch ($type) {
            case 'contact':
                $item = ContactRequest::findOrFail($id);
                break;

            case 'product':
                $item = ProductsComments::findOrFail($id);
                break;

            case 'article':
                $item = ArticleComments::with('article.category', 'article.comments')->findOrFail($id);
                break;

            case 'warehouse':
                $item = ArticleComments::with([
                        'article.category',
                        'article.comments'
                    ])
                    ->whereHas('article.category', function ($q) {
                        $q->where('name', 'Dịch vụ thuê kho');
                    })
                    ->findOrFail($id);
            break;

            default:
                return redirect()->back()->with('error', 'Loại không hợp lệ');
        }

        return view('admin.comments.detail', compact('item', 'type'));
    }

    public function reply($id)
    {
        $comment = ContactRequest::findOrFail($id);
        $comment->status = 'replied';
        $comment->save();

        return redirect()->back()->with('success', 'Đã xác nhận phản hồi liên hệ.');
    }

}
