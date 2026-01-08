@extends('admin.layouts.app')

@section('title', 'News List')
@section('page-title', 'News Articles')

@section('content')
<div class="table-card">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">All Articles</h5>
        @if(Route::has('admin.news.store'))
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createArticleModal">Create Article</button>
        @endif
    </div>

    <!-- Create Article Modal -->
    <div class="modal fade" id="createArticleModal" tabindex="-1" aria-labelledby="createArticleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="createArticleModalLabel">Create Article</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            @include('admin.news._form', ['news' => null])
          </div>
        </div>
      </div>
    </div>

    @push('scripts')
    @if($errors->any())
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalEl = document.getElementById('createArticleModal');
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
                    <th>Category</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $item)
                <tr>
                    <td>{{ Str::limit($item->title, 60) }}</td>
                    <td>{{ $item->category ?? '-' }}</td>
                    <td>{{ number_format($item->views ?? 0) }}</td>
                    <td>{{ $item->is_published ? 'Published' : 'Draft' }}</td>
                    <td>{{ $item->created_at->format('M d, Y') }}</td>
                    <td>
                        @if(Route::has('admin.news.edit'))
                        <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @endif
                        <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">No articles yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $news->links() }}
    </div>
</div>
@endsection
