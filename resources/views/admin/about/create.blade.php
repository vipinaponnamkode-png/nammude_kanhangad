@extends('admin.layouts.app')

@section('title', 'Create Section')
@section('page-title', 'Create Section')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Create About Section</h5>
    @include('admin.about._form', ['about' => null])
</div>
@endsection
