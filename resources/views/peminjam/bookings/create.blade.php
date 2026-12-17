<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Ajukan Peminjaman Ruangan') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="POST" action="{{ route('bookings.store') }}" class="space-y-4 bg-white p-6 shadow sm:rounded-lg">
                @csrf

                <div>
                    <label class="block text-sm font-medium">{{ __('Ruangan') }}</label>
                    <select name="room_id" class="mt-1 w-full rounded border-gray-300" required>
                        <option value="">-- {{ __('Pilih Ruangan') }} --</option>
                        @foreach ($rooms as $r)
                            <option value="{{ $r->id }}" @selected(old('room_id') == $r->id)>
                                {{ $r->name }} - {{ $r->building->name }} ({{ __('Kapasitas') }} {{ $r->capacity }})
                                @if ($r->facilities->count()) | {{ $r->facilities->pluck('name')->join(', ') }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Tanggal') }}</label>
                    <input type="date" name="booking_date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">{{ __('Jam Mulai') }}</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" class="mt-1 w-full rounded border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">{{ __('Jam Selesai') }}</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" class="mt-1 w-full rounded border-gray-300" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Keperluan') }}</label>
                    <input type="text" name="purpose" value="{{ old('purpose') }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>

                <div class="flex gap-2">
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Kirim Pengajuan') }}</button>
                    <a href="{{ route('bookings.index') }}" class="rounded bg-gray-200 px-4 py-2">{{ __('Batal') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>