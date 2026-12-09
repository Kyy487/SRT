@php($model = $announcement)
<div>
    <x-input-label for="title" value="Judul" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                  :value="old('title', $model?->title)" required />
    <x-input-error :messages="$errors->get('title')" class="mt-1" />
</div>
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="priority" value="Prioritas" />
        <select id="priority" name="priority" class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            @foreach ($priorities as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $model?->priority?->value) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('priority')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="published_at" value="Jadwal Publikasi (opsional)" />
        <x-text-input id="published_at" name="published_at" type="datetime-local" class="mt-1 block w-full"
                      :value="old('published_at', $model?->published_at?->format('Y-m-d\TH:i'))" />
        <p class="mt-1 text-xs text-slate-500">Kosongkan untuk publikasi langsung.</p>
    </div>
</div>
<div>
    <x-input-label for="content" value="Isi Pengumuman" />
    <textarea id="content" name="content" rows="6"
              class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500" required>{{ old('content', $model?->content) }}</textarea>
    <x-input-error :messages="$errors->get('content')" class="mt-1" />
</div>
