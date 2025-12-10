<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArticleCategory;

class ArticleCategoryController extends Controller
{
    private $article_categories;

    public function __construct(ArticleCategory $article_categories){
        $this->article_categories = $article_categories;
    }

    public function index(){
        $article_categories = $this->article_categories->orderBy('id')->paginate(5);
        return view('admin.article-categories.index',compact('article_categories'));
    }

    public function create(){
        return view('admin.article-categories.add');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:article_categories,name',
        ]);

        $this->article_categories->create([
            'name' => $request->name,
        ]);

        return redirect()
                ->route('article-categories.index')
                ->with('success', 'Danh mục bài viết đã được tạo thành công!');
    }


    public function edit($id){
        $article_categories = $this->article_categories->find($id);
        return view('admin.article-categories.edit',compact('article_categories'));
    }

    public function update($id,Request $request){
        $this->article_categories->find($id)->update([
        'name' => $request->name,
    ]);
        return redirect()->route('article-categories.index');
    }

    public function delete($id){
         $this->article_categories->find($id)->delete();
         return redirect()->route('article-categories.index');
    }
}
