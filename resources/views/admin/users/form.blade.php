<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $user->exists ? __('Edit User') : __('Tambah User') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-flash />
            <form method="POST"
                  action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
                  class="space-y-4 bg-white p-6 shadow sm:rounded-lg">
                @csrf
                @if ($user->exists) @method('PUT') @endif

                <div>
                    <label class="block text-sm font-medium">{{ __('Nama') }}</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded border-gray-300" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ __('Telepon') }}</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Role</label>
                    <select name="role" class="mt-1 w-full rounded border-gray-300" required>
                        @foreach (['admin', 'petugas', 'peminjam'] as $r)
                            <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">
                        Password @if ($user->exists) <span class="text-gray-500">({{ __('kosongkan jika tidak diubah') }})</span> @endif
                    </label>
                    <input type="password" name="password" class="mt-1 w-full rounded border-gray-300" @required(!$user->exists)>
                </div>

                <div class="flex gap-2">
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Simpan') }}</button>
                    <a href="{{ route('admin.users.index') }}" class="rounded bg-gray-200 px-4 py-2">{{ __('Batal') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>