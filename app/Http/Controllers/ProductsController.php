<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use App\Models\Suppliers;
use App\Components\Options;
use Illuminate\Support\Str;

    use Illuminate\Support\Facades\DB;


class ProductsController extends Controller
{
    private $products;

    public function __construct(Products $products)
    {
        $this->products = $products;
    }

    public function getCategory()
    {
        $categories = ProductCategory::all();
        $options = new Options($categories);
        return $options->categoryOptions(); 
    }

    public function getUnit()
    {
        $units = ProductUnit::all();
        $options = new Options($units);
        return $options->UnitOptions(); 
    }

        public function getSupplier()
    {
        $units = Suppliers::all();
        $options = new Options($units);
        return $options->SupplierOptions(); 
    }

    public function uploadThumbnail(Request $request, $oldThumbnail = null)
    {
        if ($request->hasFile('image_url')) {
            $thumbnail = $request->file('image_url');
            $file_name = time().'_'.$thumbnail->getClientOriginalName();
            $path = $thumbnail->storeAs('images', $file_name, 'public');
            return '/storage/' . $path;
        } else {
            return $oldThumbnail;
        }
    }

    public function index()
    {
        $products = $this->products->with(['category', 'unit','supplier'])->latest('id')->paginate(5);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $CategoryOptions = $this->getCategory();
        $UnitOptions = $this->getUnit();
        $SupplierOptioms = $this->getSupplier();
        return view('admin.products.add', compact('CategoryOptions', 'UnitOptions','SupplierOptioms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'image_url'    => 'nullable|mimes:jpg,png,pdf|max:2048',
            'description'  => 'nullable|string',
            'category_id'  => 'nullable|integer|exists:product_categories,id',
            'supplier_id'  => 'nullable|integer|exists:suppliers,id', 
            'unit_id'      => 'nullable|integer|exists:product_units,id',
            'price'        => 'nullable|numeric|min:0',
            'specification'=> 'nullable|string|max:255',
            'origin'       => 'nullable|string|max:255',
            'expiry_period'=> 'nullable|integer|min:1',
        ]);

        $thumbnailPath = $this->uploadThumbnail($request);

        $this->products->create([
            'product_name'  => $request->product_name,
            'image_url'     => $thumbnailPath,
            'description'   => $request->description,
            'category_id'   => $request->category_id,
            'unit_id'       => $request->unit_id,
            'price'         => $request->price,
            'specification' => $request->specification,
            'origin'        => $request->origin,
            'supplier_id'   => $request->supplier_id, 
            'expiry_period' => $request->expiry_period,
            'status'        => 'hidden',
        ]);

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công');
    }


    public function edit($id)
    {
        $product = $this->products->with(['category', 'unit','supplier'])->findOrFail($id);
        $CategoryOptions = $this->getCategory();
        $UnitOptions = $this->getUnit();
        $SupplierOptioms = $this->getSupplier();
        return view('admin.products.edit', compact('product', 'CategoryOptions', 'UnitOptions','SupplierOptioms'));
    }

    public function update($id, Request $request)
    {   
        $product = $this->products->findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:255',
            'image_url'    => 'nullable|mimes:jpg,png,pdf|max:2048',
            'description'  => 'nullable|string',
            'category_id'  => 'nullable|integer|exists:product_categories,id',
            'supplier_id'  => 'nullable|integer|exists:suppliers,id',
            'unit_id'      => 'nullable|integer|exists:product_units,id',
            'price'        => 'nullable|numeric|min:0',
            'specification'=> 'nullable|string|max:255',
            'origin'       => 'nullable|string|max:255',
            'expiry_period'=> 'nullable|integer|min:1',
        ]);

        $thumbnailPath = $this->uploadThumbnail($request, $product->image_url);

        $product->update([
            'product_name'  => $request->product_name,
            'image_url'     => $thumbnailPath,
            'description'   => $request->description,
            'category_id'   => $request->category_id,
            'unit_id'       => $request->unit_id,
            'price'         => $request->price,
            'specification' => $request->specification,
            'origin'        => $request->origin,
            'supplier_id'   => $request->supplier_id, 
            'expiry_period' => $request->expiry_period,
            'status'        => $product->status,
        ]);

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công');
    }


    public function delete($id)
    {
        $product = $this->products->findOrFail($id);
        $product->delete();

        return redirect()->route('products.index');
    }

    public function detail($id)
    {
        $product = $this->products->with(['category', 'unit','supplier'])->findOrFail($id);
        return view('admin.products.detail', compact('product'));
    }

    public function show($id)
    {
        $product = Products::findOrFail($id);
        $product->status = 'visible';
        $product->save();

        return redirect()->route('products.index');
    }

    public function hide($id)
    {
        $product = Products::findOrFail($id);
        $product->status = 'hidden';
        $product->save();

        return redirect()->route('products.index');
    }




public function filter(Request $request)
{
    // Lấy danh sách categories & suppliers cho sidebar
    $categories = ProductCategory::all();
    $suppliers  = Suppliers::all();

    // Lấy giá trị đã chọn (nếu có)
    $selectedCategories = $request->input('categories', []);
    $selectedSuppliers  = $request->input('suppliers', []);

    // Bắt buộc: Query Builder
    $query = Products::query();

    // -------------------------
    // Lọc danh mục
    // -------------------------
    if (!empty($selectedCategories)) {
        $query->whereIn('category_id', array_map('intval', $selectedCategories));
        }
    
    // -------------------------
    // Lọc nhà cung cấp
    // -------------------------
    if (!empty($selectedSuppliers)) {
        $query->whereIn('supplier_id', $selectedSuppliers);
    }

    // -------------------------
    // Lọc theo giá
    // -------------------------
    if ($request->filled('price_min')) {
        $query->where('price', '>=', $request->price_min);
    }

    if ($request->filled('price_max')) {
        $query->where('price', '<=', $request->price_max);
    }
        // Sắp xếp theo giá
    // -------------------------
    if ($request->filled('sort')) {
        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest('id');
                break;
        }
    } else {
        $query->latest('id'); 
    }

    // -------------------------
    // Lấy danh sách sản phẩm
    // -------------------------
    $products = $query->paginate(16)->withQueryString();

    return view('pages.store.index', compact(
        'products',
        'categories',
        'suppliers',
        'selectedCategories',
        'selectedSuppliers'
    ));
}
}
