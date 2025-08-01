@extends('layouts.app')
@section('title', 'Edit User')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Edit User</h2>

    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $user->name }}" class="form-control mb-2" placeholder="Nama" required>
        <input type="text" name="username" value="{{ $user->username }}" class="form-control mb-2" placeholder="Username" required>
        <input type="email" name="email" value="{{ $user->email }}" class="form-control mb-2" placeholder="Email" required>

        <select name="role" class="form-control mb-4">
            <option value="pegawai" {{ $user->role == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
            <option value="manager" {{ $user->role == 'manager' ? 'selected' : '' }}>Manager</option>
        </select>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
