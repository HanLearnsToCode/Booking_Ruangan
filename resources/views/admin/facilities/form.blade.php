<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $facility->exists ? __('Edit Fasilitas') : __('Tambah Fasilitas') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="POST"
                  action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
                  class="space-y-4 bg-white p-6 shadow sm:rounded-lg">
                @csrf
                @if ($facility->exists) @method('PUT') @endif

                <div>
                    <label class="block text-sm font-medium">{{ __('Nama') }}</label>
                    <input type="text" name="name" value="{{ old('name', $facility->name) }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>

                <div class="flex gap-2">
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Simpan') }}</button>
                    <a href="{{ route('admin.facilities.index') }}" class="rounded bg-gray-200 px-4 py-2">{{ __('Batal') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>