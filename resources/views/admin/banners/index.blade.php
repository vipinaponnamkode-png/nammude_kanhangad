@extends('admin.layouts.app')

@section('title','Banners')
@section('page-title','Manage Banners')

@section('content')
<div class="table-card">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Site Banners</h5>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">Create Banner</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    <td>{{ Str::limit($banner->title, 60) }}</td>
                    <td>
                        @if($banner->image)
                            <img src="{{ asset('storage/'.$banner->image) }}" style="max-width:120px" class="img-thumbnail" alt="">
                        @endif
                    </td>
                    <td>{{ $banner->order }}</td>
                    <td>{!! $banner->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}</td>
                    <td>
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete banner?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">No banners yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $banners->links() }}</div>
</div>
@endsection