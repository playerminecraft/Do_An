<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Suppliers;

class SuppliersController extends Controller
{
    private $suppliers;

    public function __construct(Suppliers $suppliers){
        $this->suppliers = $suppliers;
    }

    public function index(){
        $suppliers = $this->suppliers->orderBy('id')->paginate(5);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create(){
        return view('admin.suppliers.add');
    }
    
    public function store(Request $request){
        $this->suppliers->create([
            'supplier_name' => $request->supplier_name,
            'contact_name'  => $request->contact_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'description'   => $request->description,
        ]);

        return redirect()->route('suppliers.index');
    }

    public function edit($id){
        $supplier = $this->suppliers->find($id);
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update($id, Request $request){
        $this->suppliers->find($id)->update([
            'supplier_name' => $request->supplier_name,
            'contact_name'  => $request->contact_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'description'   => $request->description,
        ]);

        return redirect()->route('suppliers.index');
    }

    public function delete($id){
        $this->suppliers->find($id)->delete();
        return redirect()->route('suppliers.index');
    }
}
