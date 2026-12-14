@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'placeholder' => '-- Select --',
])

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:ring-2',
            'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has($name),
            'border-gray-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has($name),
        ]) }}
    >
        <option value="">{{ $placeholder }}</option>

        @foreach ($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) === $option)>
                {{ $option }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
