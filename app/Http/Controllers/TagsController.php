<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tags;

class TagsController extends Controller
{
    private $tags;

    public function __construct(Tags $tags){
        $this->tags = $tags;
    }

    public function index(){
        $tags = Tags::orderBy('id')->paginate(5);
        return view('admin.tags.index', compact('tags'));
    }

    public function create(){
        return view('admin.tags.add');
    }
    
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
        ]);
        $this->tags->create([
            'name' => $request->name,
        ]);

        return redirect()
                ->route('tags.index')
                ->with('success', 'Tag đã được tạo thành công!');
    }


    public function edit($id){
        $tags = $this->tags->find($id);
        return view('admin.tags.edit',compact('tags'));
    }

    public function update($id,Request $request){
        $this->tags->find($id)->update([
        'name' => $request->name,
    ]);
        return redirect()->route('tags.index');
    }

    public function delete($id){
         $this->tags->find($id)->delete();
         return redirect()->route('tags.index');
    }
}
