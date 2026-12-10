{{--
    Komponen upload gambar dengan preview.
    Parameter: $name, $label, $current (url gambar lama / null), $required (bool), $removable (bool)
--}}
@php
    $inputId = 'upload_' . $name;
    $required = $required ?? false;
    $removable = $removable ?? false;
@endphp

<label class="form-label" for="{{ $inputId }}">
    {{ $label }} @if ($required)<span class="req">*</span>@endif
</label>

<label for="{{ $inputId }}" class="upload-box @error($name) is-invalid @enderror">
    <img id="{{ $inputId }}_preview"
         src="{{ $current ?? '' }}"
         class="upload-preview {{ ! empty($current) ? 'show' : '' }}"
         alt="Preview gambar">

    <div class="d-flex flex-column align-items-center gap-1">
        <span class="stat-icon" style="background:#f0efff;color:#635bff;width:42px;height:42px;border-radius:12px;">
            <x-icon name="upload" size="20" />
        </span>
        <div class="fw-semibold mt-1" id="{{ $inputId }}_label">
            {{ ! empty($current) ? 'Klik untuk mengganti gambar' : 'Klik untuk memilih gambar' }}
        </div>
        <div class="form-text m-0">Format JPG, JPEG, PNG, atau WEBP · Maksimal 2 MB</div>
    </div>
</label>

<input type="file"
       name="{{ $name }}"
       id="{{ $inputId }}"
       class="d-none"
       accept="image/jpeg,image/png,image/webp"
       data-preview="#{{ $inputId }}_preview"
       data-label="#{{ $inputId }}_label">

@error($name)
    <div class="text-danger small mt-2">{{ $message }}</div>
@enderror

@if ($removable && ! empty($current))
    <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="{{ $inputId }}_remove">
        <label class="form-check-label small text-danger" for="{{ $inputId }}_remove">Hapus gambar saat ini</label>
    </div>
@endif
