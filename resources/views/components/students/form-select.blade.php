@props(['name', 'label'])
<div class="mb-4">
    <label for="{{ $name }}" class="block mb-1.5 text-sm font-medium text-gray-700">
        {{ $label }}
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full px-3 py-2 rounded-md border border-gray-300 bg-white text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20']) }}
    >
        {{ $slot }}
    </select>
    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>