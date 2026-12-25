@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => null, 'col' => 'col-md-6', 'placeholder' => '—'])
@php
    $val = old($name, $value);
    $obligatoire = $attributes->has('required');
    $classe = $errors->has($name) ? 'is-invalid' : '';
@endphp
<div class="{{ $col }}">
    <label class="form-label" for="{{ $name }}">{{ $label }} @if ($obligatoire)<span class="text-danger">*</span>@endif</label>
    @if ($options !== null)
        <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['form-select', $classe]) }}>
            <option value="">{{ $placeholder }}</option>
            @foreach ($options as $cle => $texte)
                <option value="{{ $cle }}" @selected((string) $val === (string) $cle)>{{ $texte }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" {{ $attributes->class(['form-control', $classe]) }}>{{ $val }}</textarea>
    @else
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $val }}" {{ $attributes->class(['form-control', $classe]) }}>
    @endif
</div>
