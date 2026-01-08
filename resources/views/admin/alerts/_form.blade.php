@php
    $alertModel = $alert ?? null;
    if ($alertModel && Route::has('admin.alerts.update')) {
        $formAction = route('admin.alerts.update', $alertModel);
    } elseif (Route::has('admin.alerts.store')) {
        $formAction = route('admin.alerts.store');
    } else {
        $formAction = '#';
    }
@endphp

<form action="{{ $formAction }}" method="POST">
    @csrf
    @if($alertModel)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', optional($alertModel)->title) }}" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror" required>{{ old('message', optional($alertModel)->message) }}</textarea>
        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Level</label>
            <select name="level" class="form-select">
                <option value="Low" {{ old('level', optional($alertModel)->level) == 'Low' ? 'selected' : '' }}>Low</option>
                <option value="Medium" {{ old('level', optional($alertModel)->level) == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ old('level', optional($alertModel)->level) == 'High' ? 'selected' : '' }}>High</option>
                <option value="Critical" {{ old('level', optional($alertModel)->level) == 'Critical' ? 'selected' : '' }}>Critical</option>
            </select>
        </div>
        <div class="col-md-6 align-self-end">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', optional($alertModel)->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="isActive">Active</label>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $alertModel ? 'Update' : 'Create' }}</button>
        <a href="{{ route('admin.alerts.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>