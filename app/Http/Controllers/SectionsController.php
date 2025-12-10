<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageSection;
use App\Models\Sections;

class SectionsController extends Controller
{   
   public function uploadImage(Request $request, $oldImage = null)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $file_name = time().'_'.$image->getClientOriginalName();
            $path = $image->storeAs('images', $file_name, 'public');
            return '/storage/' . $path;
        } else {
            return $oldImage;
        }
    }

public function edit(string $page_id, string $section_id)
{
    $section = Sections::findOrFail($section_id);



    $page_section = PageSection::where('section_id', $section_id)->firstOrFail();

    return view('admin.sections.edit', compact('page_id', 'section_id', 'section', 'page_section'));
}





    public function update(Request $request, $page_id, $section_id)
    {
        $page_section = PageSection::where('section_id', $section_id)->firstOrFail();

        $imagePath = $this->uploadImage($request, $page_section->image);

        $page_section->update([
            'title'      => $request->title,
            'image'      => $imagePath,
            'sub_title'  => $request->sub_title,
            'desc_title' => $request->desc_title,
            'content'    => $request->content,
        ]);

        return redirect()->route('pages.index')
                        ->with('success', 'Cập nhật section thành công!');
    }




}
