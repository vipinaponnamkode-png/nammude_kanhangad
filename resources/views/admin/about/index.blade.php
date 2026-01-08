@extends('admin.layouts.app')

@section('title', 'About Sections')
@section('page-title', 'About Sections')

@section('content')
<div class="table-card">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">All Sections</h5>
        @if(Route::has('admin.about.store'))
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSectionModal">Create Section</button>
        @endif
    </div>

    <!-- Create Section Modal -->
    <div class="modal fade" id="createSectionModal" tabindex="-1" aria-labelledby="createSectionModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="createSectionModalLabel">Create Section</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            @include('admin.about._form', ['about' => null])
          </div>
        </div>
      </div>
    </div>

    @push('scripts')
    @if($errors->any())
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalEl = document.getElementById('createSectionModal');
        if (modalEl) {
            var myModal = new bootstrap.Modal(modalEl);
            myModal.show();
        }
    });
    </script>
    @endif
    @endpush

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Order</th>
                    <th>Visible</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sections as $section)
                <tr>
                    <td>{{ Str::limit($section->title, 80) }}</td>
                    <td>{{ $section->slug }}</td>
                    <td>{{ $section->order ?? '-' }}</td>
                    <td>
                        @if($section->is_visible)
                        <span class="badge bg-success">Visible</span>
                        @else
                        <span class="badge bg-secondary">Hidden</span>
                        @endif
                    </td>
                    <td>
                        @if(Route::has('admin.about.edit'))
                        <a href="{{ route('admin.about.edit', $section) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @endif

                        <form action="{{ route('admin.about.destroy', $section) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this section?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">No sections found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
