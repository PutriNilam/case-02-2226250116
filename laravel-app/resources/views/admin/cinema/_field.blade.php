@php($value = old($name, data_get($movie ?? $studio ?? $schedule ?? null, $name, $default ?? '')))
@if (($type ?? 'text') === 'date' && $value instanceof \DateTimeInterface)
    @php($value = $value->format('Y-m-d'))
@endif
<label>
    <span>{{ $label }}</span>
    @if (($type ?? 'text') === 'textarea')
        <textarea name="{{ $name }}" rows="{{ $rows ?? 4 }}" {{ !empty($required) ? 'required' : '' }}>{{ $value }}</textarea>
    @else
        <input type="{{ $type ?? 'text' }}" name="{{ $name }}" value="{{ $value }}" {{ isset($min) ? "min=$min" : '' }} {{ isset($max) ? "max=$max" : '' }} {{ !empty($required) ? 'required' : '' }}>
    @endif
    @error($name)<small class="field-error">{{ $message }}</small>@enderror
</label>
