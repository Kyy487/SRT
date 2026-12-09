@php($model = $event)
<div>
    <x-input-label for="title" value="Judul Agenda" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                  :value="old('title', $model?->title)" required />
    <x-input-error :messages="$errors->get('title')" class="mt-1" />
</div>
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="category" value="Kategori" />
        <select id="category" name="category" class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
            @foreach ($categories as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $model?->category?->value) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="location" value="Lokasi" />
        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
                      :value="old('location', $model?->location)" required />
        <x-input-error :messages="$errors->get('location')" class="mt-1" />
    </div>
</div>
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="start_time" value="Mulai" />
        <x-text-input id="start_time" name="start_time" type="datetime-local" class="mt-1 block w-full"
                      :value="old('start_time', $model?->start_time?->format('Y-m-d\TH:i'))" required />
        <x-input-error :messages="$errors->get('start_time')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="end_time" value="Selesai" />
        <x-text-input id="end_time" name="end_time" type="datetime-local" class="mt-1 block w-full"
                      :value="old('end_time', $model?->end_time?->format('Y-m-d\TH:i'))" required />
        <x-input-error :messages="$errors->get('end_time')" class="mt-1" />
    </div>
</div>
<div>
    <x-input-label for="description" value="Deskripsi (opsional)" />
    <textarea id="description" name="description" rows="3"
              class="mt-1 block w-full rounded-md border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $model?->description) }}</textarea>
</div>
