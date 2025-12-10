<?php

namespace App\Http\Controllers;
use App\Models\ProductUnit;

use Illuminate\Http\Request;

class ProductUnitController extends Controller
{
  public function index()
    {
        $units = ProductUnit::paginate(10);
        return view('admin.product_units.index', compact('units'));
    }

    public function create()
    {
        return view('admin.product_units.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_name' => 'required|string|unique:product_units,unit_name',
            'symbol'    => 'nullable|string|unique:product_units,symbol',
        ]);

        ProductUnit::create($request->only(['unit_name', 'symbol']));

        return redirect()->route('product_units.index')
                        ->with('success', 'Đơn vị sản phẩm đã được tạo thành công!');
    }


        public function edit($id)
    {
        $units= ProductUnit::findOrFail($id);
        return view('admin.product_units.edit', compact('units'));
    }


    public function update(Request $request, $id)
    {
            $request->validate([
                'unit_name' => 'required|string',
                'symbol' =>'nullable|string',
            ]);

            $productCategory = ProductUnit::findOrFail($id);
            $productCategory->update($request->all());

            return redirect()->route('product_units.index')
                            ->with('success', 'Danh mục sản phẩm đã được cập nhật!');
    }

    public function delete($id)
    {
        $unit = ProductUnit::findOrFail($id);
        $unit->delete();
        return redirect()->route('product_units.index')
                        ->with('success', 'Đơn vị tính đã được xóa!');
    }

}
