<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('User') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <a href="{{ route('admin.users.create') }}" class="mb-4 inline-block rounded bg-indigo-600 px-4 py-2 text-white">+ {{ __('Tambah User') }}</a>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">#</th>
                                <th>{{ __('Nama') }}</th>
                                <th>Email</th>
                                <th>{{ __('Telepon') }}</th>
                                <th>Role</th>
                                <th>{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $u)
                                <tr class="border-b">
                                    <td class="py-2">{{ $users->firstItem() + $loop->index }}</td>
                                    <td>{{ $u->name }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>{{ $u->phone }}</td>
                                    <td>{{ $u->role }}</td>
                                    <td class="flex gap-2 py-2">
                                        <a href="{{ route('admin.users.edit', $u) }}" class="rounded bg-yellow-500 px-3 py-1 text-white">{{ __('Edit') }}</a>
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('{{ __('Yakin hapus?') }}')">
                                            @csrf @method('DELETE')
                                            <button class="rounded bg-red-600 px-3 py-1 text-white">{{ __('Hapus') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-4 text-center text-gray-500">{{ __('Belum ada data.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>