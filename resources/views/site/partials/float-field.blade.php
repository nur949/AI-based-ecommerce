{{-- Floating-label input used on the account, wholesale and vendor forms. --}}
@php $type = $type ?? 'text'; @endphp
<div class="float-field">
    @if ($type === 'textarea')
        <textarea class="input @error($name) is-invalid @enderror" id="{{ $id ?? $name }}" name="{{ $name }}" rows="{{ $rows ?? 3 }}" placeholder=" " @if ($required ?? false) required @endif>{{ old($name, $value ?? '') }}</textarea>
    @else
        <input class="input @error($name) is-invalid @enderror" id="{{ $id ?? $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value ?? '') }}" placeholder=" "
            @if ($required ?? false) required @endif @if ($autocomplete ?? null) autocomplete="{{ $autocomplete }}" @endif @if ($type === 'tel') inputmode="numeric" @endif>
    @endif
    <label for="{{ $id ?? $name }}">{{ $label }}</label>
    {!! icon($icon ?? 'file-text', 'icon ff-icon') !!}
</div>
@error($name)<div class="error ff-error">{{ $message }}</div>@enderror
