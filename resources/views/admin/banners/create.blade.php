@extends('admin.layouts.app')

@section('title','Create Banner')
@section('page-title','Create Banner')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Create Banner</h5>
    @include('admin.banners._form', ['banner' => null])
</div>
@endsection