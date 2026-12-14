@php($model = $event)

<div class="space-y-4">
    <div>
        <x-input-label for="title" value="Judul Agenda" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
        <x-text-input id="title" name="title" type="text"
                      placeholder="Contoh: Kerja Bakti Rutin Bulanan"
                      class="mt-1.5 block min-h-[42px] w-full text-xs"
                      :value="old('title', $model?->title)" required />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="category" value="Kategori Kegiatan" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
            <select id="category" name="category"
                    class="mt-1.5 block min-h-[42px] w-full rounded-lg border-[#9f1239]/30 bg-white text-xs font-semibold text-[#4c0519] focus:border-[#e11d48] focus:ring-[#e11d48]">
                @foreach ($categories as $value => $label)
                    <option value="{{ $value }}" @selected(old('category', $model?->category?->value) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="location" value="Lokasi Pelaksanaan" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
            <x-text-input id="location" name="location" type="text"
                          placeholder="Contoh: Balai Warga / Pos Ronda RT"
                          class="mt-1.5 block min-h-[42px] w-full text-xs"
                          :value="old('location', $model?->location)" required />
            <x-input-error :messages="$errors->get('location')" class="mt-1" />
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="start_time" value="Waktu Mulai" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
            <x-text-input id="start_time" name="start_time" type="datetime-local"
                          class="mt-1.5 block min-h-[42px] w-full text-xs"
                          :value="old('start_time', $model?->start_time?->format('Y-m-d\TH:i'))" required />
            <x-input-error :messages="$errors->get('start_time')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="end_time" value="Waktu Selesai" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
            <x-text-input id="end_time" name="end_time" type="datetime-local"
                          class="mt-1.5 block min-h-[42px] w-full text-xs"
                          :value="old('end_time', $model?->end_time?->format('Y-m-d\TH:i'))" required />
            <x-input-error :messages="$errors->get('end_time')" class="mt-1" />
        </div>
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi Agenda (Opsional)" class="text-xs font-semibold uppercase tracking-wider text-[#831843]" />
        <textarea id="description" name="description" rows="3"
                  placeholder="Tuliskan rincian kegiatan, perlengkapan yang perlu dibawa warga, atau catatan tambahan..."
                  class="mt-1.5 block w-full rounded-lg border-[#9f1239]/30 bg-white text-xs text-[#4c0519] placeholder:text-[#4c0519]/40 focus:border-[#e11d48] focus:ring-[#e11d48]">{{ old('description', $model?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1" />
    </div>
</div>