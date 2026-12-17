@php
    $badge = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'disetujui' => 'bg-green-100 text-green-800',
        'ditolak' => 'bg-red-100 text-red-800',
        'dibatalkan' => 'bg-gray-200 text-gray-700',
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Riwayat Peminjaman') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <a href="{{ route('bookings.create') }}" class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">+ {{ __('Ajukan Peminjaman') }}</a>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">#</th>
                                <th>{{ __('Ruangan') }}</th>
                                <th>{{ __('Tanggal') }}</th>
                                <th>{{ __('Jam') }}</th>
                                <th>{{ __('Keperluan') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $b)
                                <tr class="border-b">
                                    <td class="py-2">{{ $bookings->firstItem() + $loop->index }}</td>
                                    <td>{{ $b->room->name }} ({{ $b->room->building->name }})</td>
                                    <td>{{ $b->booking_date }}</td>
                                    <td>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
                                    <td>{{ $b->purpose }}</td>
                                    <td>
                                        <span class="rounded px-2 py-1 text-xs {{ $badge[$b->status] ?? '' }}">{{ $b->status }}</span>
                                        @if ($b->status === 'ditolak' && $b->reject_reason)
                                            <div class="mt-1 text-xs text-red-600">{{ __('Alasan') }}: {{ $b->reject_reason }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($b->status === 'pending')
                                            <form method="POST" action="{{ route('bookings.cancel', $b) }}" onsubmit="return confirm('{{ __('Batalkan pengajuan?') }}')">
                                                @csrf @method('PATCH')
                                                <button class="rounded bg-red-600 px-3 py-1 text-white">{{ __('Batalkan') }}</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-4 text-center text-gray-500">{{ __('Belum ada data.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $bookings->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>