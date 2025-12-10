<?php

namespace App\Http\Controllers;
use App\Models\Pages;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    private $pages;

    public function __construct(Pages $pages){
        $this->pages = $pages;
    }

    public function index(){
        $pages = $this->pages->with(['sections'])->orderBy('id', 'asc')->get();;
        return view('admin.pages.index',compact('pages'));
    }

    public function create(){
        return view('admin.pages.add');
    }
    
   public function store(Request $request){
    $this->pages->create([
        'name' => $request->name,
    ]);
        return redirect()->route('pages.index');
    }

    public function edit($id){
        $pages = $this->pages->find($id);
        return view('admin.pages.edit',compact('pages'));
    }

    public function update($id,Request $request){
        $this->pages->find($id)->update([
        'name' => $request->name,
    ]);
        return redirect()->route('pages.index');
    }

    public function delete($id){
         $this->pages->find($id)->delete();
         return redirect()->route('pages.index');
    }
}
