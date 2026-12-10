@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-[44px] rounded-lg border-slate-300 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:ring-emerald-600']) }}>
