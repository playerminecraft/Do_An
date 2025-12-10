<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::paginate(10);
        return view('admin.product_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.product_categories.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:product_categories,name',
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.unique'   => 'Tên danh mục đã tồn tại.',
        ]);

        ProductCategory::create($request->only(['name']));

        return redirect()->route('product_categories.index')
                        ->with('success', 'Danh mục sản phẩm đã được tạo thành công!');
    }


        public function edit($id)
    {
        $productCategory = ProductCategory::findOrFail($id);
        return view('admin.product_categories.edit', compact('productCategory'));
    }


    public function update(Request $request, $id)
        {
            $request->validate([
                'name' => 'required|string',
            ]);

            $productCategory = ProductCategory::findOrFail($id);
            $productCategory->update($request->all());

            return redirect()->route('product_categories.index')
                            ->with('success', 'Danh mục sản phẩm đã được cập nhật!');
        }


        public function delete($id)
        {
            $category = ProductCategory::findOrFail($id);
            $category->delete();
            return redirect()->route('product_categories.index')
                            ->with('success', 'Danh mục sản phẩm đã được xóa!');
        }

}
