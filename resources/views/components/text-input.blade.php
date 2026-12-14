@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border-[#9f1239]/30 bg-[#fff1f2]/40 text-sm text-[#4c0519] shadow-2xs focus:border-[#e11d48] focus:bg-white focus:ring-[#e11d48]']) }}>