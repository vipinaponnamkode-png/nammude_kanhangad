@extends('admin.layouts.app')

@section('title','Edit Office')
@section('page-title','Edit Office')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Edit Office</h5>
    @include('admin.offices._form', ['office' => $office])
</div>
@endsection