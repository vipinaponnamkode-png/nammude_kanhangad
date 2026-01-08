@php
    $bannerModel = $banner ?? null;
    if ($bannerModel && Route::has('admin.banners.update')) {
        $formAction = route('admin.banners.update', $bannerModel);
    } elseif (Route::has('admin.banners.store')) {
        $formAction = route('admin.banners.store');
    } else {
        $formAction = '#';
    }
@endphp

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($bannerModel)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', optional($bannerModel)->title) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Link</label>
        <input type="url" name="link" class="form-control" value="{{ old('link', optional($bannerModel)->link) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
        <div id="imagePreview" class="mt-3">
            @if(optional($bannerModel)->image)
                <img src="{{ asset('storage/' . optional($bannerModel)->image) }}" class="img-thumbnail" style="max-width: 300px;">
            @endif
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Order</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', optional($bannerModel)->order) }}">
    </div>

    <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', optional($bannerModel)->is_active ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="isActive">Active</label>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $bannerModel ? 'Update' : 'Create' }}</button>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Cancel</a>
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