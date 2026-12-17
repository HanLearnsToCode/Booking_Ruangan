<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Gedung') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <a href="{{ route('admin.buildings.create') }}" class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">+ {{ __('Tambah Gedung') }}</a>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">#</th>
                                <th>{{ __('Nama') }}</th>
                                <th>{{ __('Alamat') }}</th>
                                <th>{{ __('Jumlah Ruangan') }}</th>
                                <th>{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($buildings as $b)
                                <tr class="border-b">
                                    <td class="py-2">{{ $buildings->firstItem() + $loop->index }}</td>
                                    <td>{{ $b->name }}</td>
                                    <td>{{ $b->address }}</td>
                                    <td>{{ $b->rooms_count }}</td>
                                    <td class="flex gap-2 py-2">
                                        <a href="{{ route('admin.buildings.edit', $b) }}" class="rounded bg-yellow-500 px-3 py-1 text-white">{{ __('Edit') }}</a>
                                        <form method="POST" action="{{ route('admin.buildings.destroy', $b) }}" onsubmit="return confirm('{{ __('Yakin hapus?') }}')">
                                            @csrf @method('DELETE')
                                            <button class="rounded bg-red-600 px-3 py-1 text-white">{{ __('Hapus') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-4 text-center text-gray-500">{{ __('Belum ada data.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $buildings->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>