@extends('layouts.app')
@section('title', 'Data User')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Data User</h2>
            <a href="{{ route('user.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                + Tambah User
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="table-auto w-full text-sm border border-gray-200">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-2 py-2 border">No</th>
                    <th class="px-2 py-2 border">Nama</th>
                    <th class="px-2 py-2 border">Username</th>
                    <th class="px-2 py-2 border">Email</th>
                    <th class="px-2 py-2 border">Role</th>
                    <th class="px-2 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="text-center">
                        <td class="px-2 py-2 border">{{ $loop->iteration }}</td>
                        <td class="px-2 py-2 border">{{ $user->name }}</td>
                        <td class="px-2 py-2 border">{{ $user->username }}</td>
                        <td class="px-2 py-2 border">{{ $user->email }}</td>
                        <td class="px-2 py-2 border">{{ $user->role }}</td>
                        <td class="px-2 py-2 border flex justify-center gap-2">
                            <a href="{{ route('user.edit', $user->id) }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded text-xs">Edit</a>
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection