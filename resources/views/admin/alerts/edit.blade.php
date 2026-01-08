@extends('admin.layouts.app')

@section('title','Edit Alert')
@section('page-title','Edit Alert')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Edit Alert</h5>
    @include('admin.alerts._form', ['alert' => $alert])
</div>
@endsection