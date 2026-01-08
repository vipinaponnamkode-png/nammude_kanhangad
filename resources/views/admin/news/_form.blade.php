@php
    $newsModel = (isset($news) && $news instanceof \App\Models\News) ? $news : null;
    if ($newsModel && Route::has('admin.news.update')) {
        $formAction = route('admin.news.update', $newsModel);
    } elseif (Route::has('admin.news.store')) {
        $formAction = route('admin.news.store');
    } else {
        $formAction = '#';
    }
@endphp

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($newsModel)
        @method('PUT')
    @endif

    <div class="mb-4">
        <label class="form-label fw-bold">Article Title *</label>
        <input type="text" name="title" 
               class="form-control @error('title') is-invalid @enderror" 
               value="{{ old('title', optional($newsModel)->title) }}" 
               placeholder="Enter article title"
               required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <label class="form-label fw-bold">Category *</label>
            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" 
                        {{ old('category', $news->category ?? '') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="col-md-6">
            <label class="form-label fw-bold">Author</label>
            <input type="text" name="author" 
                   class="form-control @error('author') is-invalid @enderror" 
                   value="{{ old('author', optional($newsModel)->author ?? 'Admin') }}" 
                   placeholder="Author name">
            @error('author')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    
    <div class="mb-4">
        <label class="form-label fw-bold">Content *</label>
        <textarea name="content" rows="10" 
                  class="form-control @error('content') is-invalid @enderror" 
                  placeholder="Write your article content here..."
                  required>{{ old('content', optional($newsModel)->content) }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="mb-4">
        <label class="form-label fw-bold">Featured Image</label>
        <input type="file" name="image" 
               class="form-control @error('image') is-invalid @enderror" 
               accept="image/*"
               onchange="previewImage(event)">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        
        <div id="imagePreview" class="mt-3">
            @if(optional($newsModel)->image)
                <img src="{{ asset('storage/' . optional($newsModel)->image) }}" 
                     class="img-thumbnail" 
                     style="max-width: 300px;" alt="Current image">
            @endif
        </div>
    </div>
    
    <hr class="my-4">
    
    <div class="row">
        <div class="col-md-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="is_published" id="isPublished" value="1"
                       {{ old('is_published', optional($newsModel)->is_published ?? true) ? 'checked' : '' }}>
        </div>
        
        <div class="col-md-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="is_featured" id="isFeatured" value="1"
                       {{ old('is_featured', $news->is_featured ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="isFeatured">
                    <i class="fas fa-star me-1"></i> Featured
                </label>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" 
                       name="is_breaking" id="isBreaking" value="1"
                       {{ old('is_breaking', $news->is_breaking ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="isBreaking">
                    <i class="fas fa-bullhorn me-1"></i> Breaking News
                </label>
            </div>
        </div>
    </div>
    
    <hr class="my-4">
    
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" @if($formAction == '#') disabled @endif>
            <i class="fas fa-save me-2"></i>
            {{ isset($news) ? 'Update Article' : 'Create Article' }}
        </button>
        @if(Route::has('admin.news.index'))
        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
            <i class="fas fa-times me-2"></i>Cancel
        </a>
        @else
        <button type="button" class="btn btn-secondary" disabled>
            <i class="fas fa-times me-2"></i>Cancel
        </button>
        @endif
    </div>
</form>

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

    // If there were validation errors and this partial is used inside a modal on the index page,
    // automatically open the modal so the user can see and fix errors.
    document.addEventListener('DOMContentLoaded', function() {
        @if ($errors->any())
            var modalEl = document.getElementById('createArticleModal');
            if (modalEl) {
                var myModal = new bootstrap.Modal(modalEl);
                myModal.show();
            }
        @endif
    });
</script>
@endpush