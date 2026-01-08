@extends('admin.layouts.app')

@section('title','Edit Banner')
@section('page-title','Edit Banner')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Edit Banner</h5>
    @include('admin.banners._form', ['banner' => $banner])
</div>
@endsection