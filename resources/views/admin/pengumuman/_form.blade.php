@php($model = $announcement)

<div class="space-y-4">
    <div>
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Judul Pengumuman</label>
        <input id="title" name="title" type="text"
               value="{{ old('title', $model?->title) }}"
               placeholder="Contoh: Jadwal Fogging & Kerja Bakti Lingkungan"
               class="mt-1.5 block h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]" required />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />
    </div>

    <div class="grid items-start gap-4 sm:grid-cols-2">
        <div>
            <label for="priority" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Tingkat Prioritas</label>
            <select id="priority" name="priority"
                    class="mt-1.5 block h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-semibold text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                @foreach ($priorities as $value => $label)
                    <option value="{{ $value }}" @selected(old('priority', $model?->priority?->value) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('priority')" class="mt-1" />
        </div>

        <div>
            <label for="published_at" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Jadwal Publikasi (Opsional)</label>
            <input id="published_at" name="published_at" type="datetime-local"
                   value="{{ old('published_at', $model?->published_at?->format('Y-m-d\TH:i')) }}"
                   class="mt-1.5 block h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]" />
            <p class="mt-1 text-[11px] leading-relaxed text-[#831843]/80">Kosongkan untuk langsung memublikasikan pengumuman.</p>
            <x-input-error :messages="$errors->get('published_at')" class="mt-1" />
        </div>
    </div>

    <div>
        <label for="content" class="block text-xs font-semibold uppercase tracking-wider text-[#831843]">Isi Pengumuman</label>
        <textarea id="content" name="content" rows="6"
                  placeholder="Tuliskan isi pengumuman secara jelas dan lengkap untuk seluruh warga..."
                  class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs leading-relaxed text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]" required>{{ old('content', $model?->content) }}</textarea>
        <x-input-error :messages="$errors->get('content')" class="mt-1" />
    </div>
</div>