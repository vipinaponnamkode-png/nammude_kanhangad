@extends('admin.layouts.app')

@section('title','Create Alert')
@section('page-title','Create Alert')

@section('content')
<div class="table-card">
    <h5 class="mb-3">Create Alert</h5>
    @include('admin.alerts._form', ['alert' => null])
</div>
@endsection