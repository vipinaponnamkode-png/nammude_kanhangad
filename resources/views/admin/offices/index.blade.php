@extends('admin.layouts.app')

@section('title', 'Offices')
@section('page-title', 'Offices')

@section('content')
<div class="table-card">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">All Offices</h5>
        @if(Route::has('admin.offices.create'))
        <a href="{{ route('admin.offices.create') }}" class="btn btn-primary">Create Office</a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($offices as $office)
                <tr>
                    <td>{{ $office->name }}</td>
                    <td>{{ $office->phone ?? '-' }}</td>
                    <td>{{ $office->email ?? '-' }}</td>
                    <td>{!! $office->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}</td>
                    <td>
                        <a href="{{ route('admin.offices.edit', $office) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.offices.destroy', $office) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No offices yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $offices->links() }}
    </div>
</div>
@endsection