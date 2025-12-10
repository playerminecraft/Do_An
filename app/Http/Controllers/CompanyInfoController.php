<?php

namespace App\Http\Controllers;
use App\Models\CompanyInfo;
use Illuminate\Http\Request;

class CompanyInfoController extends Controller
{
  public function index()
    {
        $companyInfo = CompanyInfo::getCompanyInfo();
        return view('admin.company-info.index', compact('companyInfo'));
    }

    public function edit()
    {
        $companyInfo = CompanyInfo::getCompanyInfo();
        return view('admin.company-info.edit', compact('companyInfo'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'facebook_url' => 'nullable|url',
            'zalo_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'tiktok_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'map_url' => 'nullable|url',
            'working_hours' => 'nullable|string',
        ]);

        $companyInfo = CompanyInfo::first();

        if ($companyInfo) {
            $companyInfo->update($request->all());
        } else {
            CompanyInfo::create($request->all());
        }

        return redirect()->route('company-info.index')
            ->with('success', 'Cập nhật thông tin công ty thành công!');
    }
}
