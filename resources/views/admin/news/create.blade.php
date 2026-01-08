@extends('admin.layouts.app')

@section('title', isset($news) ? 'Edit Article' : 'Create Article')
@section('page-title', isset($news) ? 'Edit News Article' : 'Create News Article')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="table-card">
            @include('admin.news._form')
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="table-card mb-3">
            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Publishing Tips</h5>
            <ul class="small text-muted ps-3">
                <li class="mb-2">Use clear, engaging titles under 60 characters</li>
                <li class="mb-2">Upload high-quality images (recommended: 1200x800px)</li>
                <li class="mb-2">Write comprehensive content with proper paragraphs</li>
                <li class="mb-2">Choose the most relevant category</li>
                <li class="mb-2">Mark as "Featured" to show on homepage</li>
                <li class="mb-2">Use "Breaking News" for urgent updates</li>
            </ul>
        </div>
        
        @if(isset($news))
        <div class="table-card">
            <h5 class="mb-3"><i class="fas fa-chart-line me-2"></i>Article Stats</h5>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Views:</span>
                <strong>{{ number_format($news->views) }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Comments:</span>
                <strong>{{ number_format($news->comments) }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Shares:</span>
                <strong>{{ number_format($news->shares) }}</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Created:</span>
                <strong>{{ $news->created_at->format('M d, Y') }}</strong>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function previewImage(event) {
        const preview = document.getElementById('imagePreview');
        const file = event.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-width: 300px;">`;
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
@endsection