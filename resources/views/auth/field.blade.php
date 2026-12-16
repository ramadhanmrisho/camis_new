<div class="appeal-auth-field">
    <label class="sr-only" for="auth-{{ $name }}">{{ $label }}</label>
    <div class="appeal-auth-input">
        <i class="material-icons" aria-hidden="true">{{ $type === 'password' ? 'lock_outline' : 'mail_outline' }}</i>
        <input id="auth-{{ $name }}" type="{{ $type }}" name="{{ $name }}"
               placeholder="{{ $label }}" autocomplete="{{ $autocomplete }}"
               @if($type === 'email') value="{{ old($name, $value ?? '') }}" @endif
               @error($name) aria-invalid="true" aria-describedby="auth-{{ $name }}-error" @enderror
               required>
        @if ($type === 'password')
            <button class="appeal-auth-password-toggle" type="button" aria-controls="auth-{{ $name }}" aria-pressed="false" aria-label="{{ __('Show :field', ['field' => $label]) }}">
                <i class="material-icons" aria-hidden="true">visibility_off</i>
            </button>
        @endif
    </div>
    @error($name)
        <p class="appeal-auth-field-error" id="auth-{{ $name }}-error" role="alert">{{ $message }}</p>
    @enderror
</div>
