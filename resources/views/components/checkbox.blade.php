<div class="mb-1">
    <input {{ $attributes->merge(['class' => '']) }} type="checkbox" id="{{ $name }}" name="{{ $name }}">
    <label for="{{ $name }}">{{ $label }}</label>
    @error($name)
        <div class="text-red-500 text-sm">{{ $message }}</div>
    @enderror
</div>
