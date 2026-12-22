{{-- Usage: pass $label, $name, optional $value, $type and $required. --}}
<div class="module-field {{ $wide ?? false ? 'full' : '' }}">
<label for="{{ $name }}">{{ $label }} @if($required ?? true)<span aria-hidden="true">*</span>@endif</label>
<input class="form-input" id="{{ $name }}" name="{{ $name }}" type="{{ $type ?? 'text' }}" value="{{ old($name, $value ?? '') }}" @if($required ?? true) required @endif>
@error($name)<p class="form-error">{{ $message }}</p>@enderror
</div>
