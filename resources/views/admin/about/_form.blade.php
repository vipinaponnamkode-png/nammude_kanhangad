@php
    $aboutModel = (isset($about) && $about instanceof \App\Models\AboutSection) ? $about : null;
    if ($aboutModel && Route::has('admin.about.update')) {
        $formAction = route('admin.about.update', $aboutModel);
    } elseif (Route::has('admin.about.store')) {
        $formAction = route('admin.about.store');
    } else {
        $formAction = '#';
    }
@endphp

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($aboutModel)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label fw-bold">Slug *</label>
        <input type="text" name="slug" 
               class="form-control @error('slug') is-invalid @enderror" 
               value="{{ old('slug', optional($aboutModel)->slug) }}" 
               placeholder="eg. overview" required>
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Title *</label>
        <input type="text" name="title" 
               class="form-control @error('title') is-invalid @enderror" 
               value="{{ old('title', optional($aboutModel)->title) }}" 
               placeholder="Section title" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Content *</label>
        <textarea name="content" rows="6" 
                  class="form-control @error('content') is-invalid @enderror" 
                  placeholder="HTML or plain text" required>{{ old('content', optional($aboutModel)->content) }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Image</label>
        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div id="imagePreview" class="mt-3">
            @if(optional($aboutModel)->image)
                <img src="{{ asset('storage/' . optional($aboutModel)->image) }}" class="img-thumbnail" style="max-width: 300px;" alt="Current image">
            @endif
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Order</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', optional($aboutModel)->order) }}" placeholder="Display order"> 
    </div>

    <div class="form-check form-switch mb-4">
        <input class="form-check-input" type="checkbox" name="is_visible" id="isVisible" value="1"
               {{ old('is_visible', optional($aboutModel)->is_visible ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="isVisible">Visible</label>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" @if($formAction == '#') disabled @endif>
            <i class="fas fa-save me-2"></i>
            {{ isset($about) ? 'Update Section' : 'Create Section' }}
        </button>
        @if(Route::has('admin.about.index'))
        <a href="{{ route('admin.about.index') }}" class="btn btn-secondary">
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
</script>
@endpush
