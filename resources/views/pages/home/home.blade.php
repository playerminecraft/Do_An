@extends('pages.layouts.page')

@section('content')
    @include('pages.partials.banner')
    @include('pages.home.introduce.intro')
    @include('pages.home.product.product')
    @include('pages.home.warehouseservice.warehouseservice')
    @include('pages.home.news.index')
    @include('pages.home.contact.index')
@endsection
