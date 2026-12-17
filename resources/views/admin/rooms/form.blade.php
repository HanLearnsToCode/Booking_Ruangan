@php
    $selected = old('facilities', $room->exists ? $room->facilities->pluck('id')->all() : []);
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $room->exists ? __('Edit Ruangan') : __('Tambah Ruangan') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="POST"
                  action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}"
                  class="space-y-4 bg-white p-6 shadow sm:rounded-lg">
                @csrf
                @if ($room->exists) @method('PUT') @endif

                <div>
                    <label class="block text-sm font-medium">{{ __('Gedung') }}</label>
                    <select name="building_id" class="mt-1 w-full rounded border-gray-300" required>
                        <option value="">-- {{ __('Pilih Gedung') }} --</option>
                        @foreach ($buildings as $b)
                            <option value="{{ $b->id }}" @selected(old('building_id', $room->building_id) == $b->id)>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Nama Ruangan') }}</label>
                    <input type="text" name="name" value="{{ old('name', $room->name) }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Kapasitas') }}</label>
                    <input type="number" min="1" name="capacity" value="{{ old('capacity', $room->capacity) }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Deskripsi') }}</label>
                    <textarea name="description" rows="3" class="mt-1 w-full rounded border-gray-300">{{ old('description', $room->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Status') }}</label>
                    <select name="status" class="mt-1 w-full rounded border-gray-300">
                        <option value="tersedia" @selected(old('status', $room->status) === 'tersedia')>tersedia</option>
                        <option value="tidak tersedia" @selected(old('status', $room->status) === 'tidak tersedia')>tidak tersedia</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Fasilitas') }}</label>
                    <div class="mt-1 grid grid-cols-2 gap-2">
                        @foreach ($facilities as $f)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="facilities[]" value="{{ $f->id }}" @checked(in_array($f->id, $selected))>
                                {{ $f->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-2">
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Simpan') }}</button>
                    <a href="{{ route('admin.rooms.index') }}" class="rounded bg-gray-200 px-4 py-2">{{ __('Batal') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>