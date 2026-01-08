@extends('admin.layouts.app')

@section('title','Create Office')
@section('page-title','Create Office')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Create Office</h5>
    @include('admin.offices._form', ['office' => null])
</div>
@endsection