@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' =>
        'bg-gray-900 text-gray-200 border-gray-700 rounded-md shadow-sm ' .
        'focus:border-blue-500 focus:ring-blue-500 ' .
        'placeholder-gray-400'
]) }}>
