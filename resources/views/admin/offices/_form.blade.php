@php
    $officeModel = $office ?? null;
    if ($officeModel && Route::has('admin.offices.update')) {
        $formAction = route('admin.offices.update', $officeModel);
    } elseif (Route::has('admin.offices.store')) {
        $formAction = route('admin.offices.store');
    } else {
        $formAction = '#';
    }
@endphp

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($officeModel)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label fw-bold">Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', optional($officeModel)->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Slug *</label>
        <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', optional($officeModel)->slug) }}" required>
        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label fw-bold">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', optional($officeModel)->phone) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', optional($officeModel)->email) }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Address</label>
        <textarea name="address" class="form-control" rows="3">{{ old('address', optional($officeModel)->address) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
        <div id="imagePreview" class="mt-3">
            @if(optional($officeModel)->image)
                <img src="{{ asset('storage/' . optional($officeModel)->image) }}" class="img-thumbnail" style="max-width: 300px;">
            @endif
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label fw-bold">Order</label>
            <input type="number" name="order" class="form-control" value="{{ old('order', optional($officeModel)->order) }}">
        </div>
        <div class="col-md-4 align-self-end">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', optional($officeModel)->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="isActive">Active</label>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" @if($formAction=='#') disabled @endif>
            <i class="fas fa-save me-2"></i> {{ $officeModel ? 'Update Office' : 'Create Office' }}
        </button>
        <a href="{{ route('admin.offices.index') }}" class="btn btn-secondary"><i class="fas fa-times me-2"></i>Cancel</a>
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