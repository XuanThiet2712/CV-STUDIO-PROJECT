<div class="mb-3">
    <label class="form-label">{{ $label }}</label>
    <input class="form-control @error($name) is-invalid @enderror" name="{{ $name }}" type="{{ $type ?? 'text' }}"
        value="{{ ($type ?? '') === 'password' ? '' : old($name, $value ?? '') }}" aria-label="{{ $label }}" required>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
