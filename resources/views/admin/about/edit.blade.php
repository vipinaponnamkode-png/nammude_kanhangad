@extends('admin.layouts.app')

@section('title', 'Edit Section')
@section('page-title', 'Edit Section')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Edit About Section</h5>
    @include('admin.about._form', ['about' => $aboutSection])
</div>
@endsection
