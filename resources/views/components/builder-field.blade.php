@props(['label', 'field', 'model', 'max' => 200, 'required' => false, 'type' => 'text', 'hint' => null, 'multiline' => false])
<div class="builder-field">
    <label for="field-{{ $field }}">{{ $label }} @if($required)<span aria-hidden="true">*</span>@endif</label>
    @if($multiline)
        <textarea id="field-{{ $field }}" x-model="{{ $model }}" maxlength="{{ $max }}" rows="3" @required($required)
            :aria-invalid="!!error('{{ $field }}')" aria-describedby="error-{{ $field }}{{ $hint ? ' hint-'.$field : '' }}"></textarea>
    @else
        <input id="field-{{ $field }}" x-model="{{ $model }}" type="{{ $type }}" maxlength="{{ $max }}" @required($required)
            :aria-invalid="!!error('{{ $field }}')" aria-describedby="error-{{ $field }}{{ $hint ? ' hint-'.$field : '' }}">
    @endif
    @if($hint)<p class="field-hint" id="hint-{{ $field }}">{{ $hint }}</p>@endif
    <p class="field-error" id="error-{{ $field }}" x-show="error('{{ $field }}')" x-text="error('{{ $field }}')" x-cloak></p>
</div>
