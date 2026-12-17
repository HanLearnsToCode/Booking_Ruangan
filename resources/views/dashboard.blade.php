<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <p class="mb-4">{{ __('Halo') }}, <b>{{ auth()->user()->name }}</b> ({{ auth()->user()->role }})</p>

                <div class="flex flex-wrap gap-3">
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.buildings.index') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Gedung') }}</a>
                        <a href="{{ route('admin.facilities.index') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Fasilitas') }}</a>
                        <a href="{{ route('admin.rooms.index') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Ruangan') }}</a>
                        <a href="{{ route('admin.users.index') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('User') }}</a>
                    @endif

                    @if (in_array(auth()->user()->role, ['admin', 'petugas']))
                        <a href="{{ route('petugas.bookings.index') }}" class="rounded bg-green-600 px-4 py-2 text-white">{{ __('Kelola Pengajuan') }}</a>
                    @endif

                    @if (auth()->user()->role === 'peminjam')
                        <a href="{{ route('bookings.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Ajukan Peminjaman') }}</a>
                        <a href="{{ route('bookings.index') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Riwayat Peminjaman') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>