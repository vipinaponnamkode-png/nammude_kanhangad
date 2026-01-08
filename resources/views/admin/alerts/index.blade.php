@extends('admin.layouts.app')

@section('title','Alerts')
@section('page-title','Manage Alerts')

@section('content')
<div class="table-card">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Emergency Alerts</h5>
        <a href="{{ route('admin.alerts.create') }}" class="btn btn-primary">Create Alert</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alerts as $alert)
                <tr>
                    <td>{{ Str::limit($alert->title, 60) }}</td>
                    <td>{{ $alert->level }}</td>
                    <td>{!! $alert->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}</td>
                    <td>{{ $alert->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        <a href="{{ route('admin.alerts.edit', $alert) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                        <form action="{{ route('admin.alerts.toggle', $alert) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-warning">Toggle</button>
                        </form>

                        <form action="{{ route('admin.alerts.destroy', $alert) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this alert?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">No alerts yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $alerts->links() }}
    </div>
</div>
@endsection