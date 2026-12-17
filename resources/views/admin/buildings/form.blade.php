<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $building->exists ? __('Edit Gedung') : __('Tambah Gedung') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="POST"
                  action="{{ $building->exists ? route('admin.buildings.update', $building) : route('admin.buildings.store') }}"
                  class="space-y-4 bg-white p-6 shadow sm:rounded-lg">
                @csrf
                @if ($building->exists) @method('PUT') @endif

                <div>
                    <label class="block text-sm font-medium">{{ __('Nama') }}</label>
                    <input type="text" name="name" value="{{ old('name', $building->name) }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Alamat') }}</label>
                    <input type="text" name="address" value="{{ old('address', $building->address) }}" class="mt-1 w-full rounded border-gray-300">
                </div>

                <div class="flex gap-2">
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Simpan') }}</button>
                    <a href="{{ route('admin.buildings.index') }}" class="rounded bg-gray-200 px-4 py-2">{{ __('Batal') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>