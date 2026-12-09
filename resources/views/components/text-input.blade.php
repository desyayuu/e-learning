@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#0B63F6] focus:ring-[#0B63F6] rounded-md shadow-sm']) }}>
