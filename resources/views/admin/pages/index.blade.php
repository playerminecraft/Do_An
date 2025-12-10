<!-- Stored in resources/views/child.blade.php -->

@extends('admin.layouts.admin')

@section('title')
       <title>Quản lý trang web</title>
@endsection

@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        @include('admin.partials.content-header',['name'=>'Trang chủ','key'=>'Quản lý trang web'])
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="container">
            <ul class="nav nav-tabs" id="pageTabs" role="tablist">
                @foreach ($pages as $index => $page)
                    <li class="nav-item" role="presentation">
                        <button 
                            class="nav-link {{ $index == 0 ? 'active' : '' }}" 
                            id="page-tab-{{ $page->id }}" 
                            data-bs-toggle="tab" 
                            data-bs-target="#page-content-{{ $page->id }}" 
                            type="button" 
                            role="tab"
                            aria-controls="page-content-{{ $page->id }}" 
                            aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                            {{ $page->template_name }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
            <div class="container">
                <div class="tab-content" id="pageTabsContent">
                    @foreach ($pages as $index => $page)
                        <div 
                            class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" 
                            id="page-content-{{ $page->id }}" 
                            role="tabpanel" 
                            aria-labelledby="page-tab-{{ $page->id }}">
                            
                            <ul>
                                  <table class="table table-bordered table-hover">
                                      <thead>
                                          <tr>
                                              <th>STT</th>
                  
                                              <th>Tên Section</th>
                                              <th>Actions</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          @foreach ($page->sections as $index => $section)
                                              <tr>
                                                  <td>{{ $index + 1 }}</td>
                                             
                                                  <td>{{ $section->name }}</td>
                                                  <td>
                                                      <div class="d-flex gap-2">                                 
                                                          <a href="{{ route('sections.edit', ['page_id' => $page->id,'section_id' => $section->id]) }}"
                                                           class="btn btn-sm btn-success px-3">
                                                                Sửa
                                                          </a>
                                                      </div>
                                                  </td>
                                              </tr>
                                          @endforeach
                                      </tbody>
                                  </table>
                            </ul>
    
                        </div>
                    @endforeach
                </div>
            </div>

        <!--end::App Content-->
      </main>
@endsection