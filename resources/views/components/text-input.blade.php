<div class="mb-4">
    <div class="flex flex-col">
        <label class="mb-1 text-sm"
            for="{{ $attributes->get('name') }}">{{ $attributes->get('label') ?? ucfirst($attributes->get('name')) }}
            @if ($attributes->get('required'))
                <span class="text-red-500">*</span>
            @endif
        </label>
        <input id="{{ $attributes->get('name') }}" {{ $attributes->merge(['class' => 'bg-gray-100 border border-gray-300 rounded p-2 rounded-lg']) }} />
        <span class="text-red-500 text-sm">
            @error($attributes->get('name'))
                {{ $message }}
            @enderror
        </span>
    </div>
</div>
