@extends('layouts.app')
@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
    <div class="form-panel">
        <h1>{{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
        <p class="muted">Atur kredensial login dan hak akses pengguna.</p>

        <form method="POST" action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">
            @csrf
            @if(isset($user))
                @method('PUT')
            @endif

            <div class="form-grid">
                <div>
                    <label for="userName">Nama Lengkap *</label>
                    <input id="userName" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                </div>

                <div>
                    <label for="userUsername">Username *</label>
                    <input id="userUsername" name="username" value="{{ old('username', $user->username ?? '') }}" required>
                </div>

                <div>
                    <label for="userEmail">Email</label>
                    <input id="userEmail" type="email" name="email" value="{{ old('email', $user->email ?? '') }}">
                </div>

                <div>
                    <label for="userPass">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '*' }}</label>
                    <input id="userPass" type="password" name="password" {{ isset($user) ? '' : 'required' }} minlength="8">
                </div>

                <div>
                    <label for="userRole">Role *</label>
                    <select id="userRole" name="role">
                        <option value="cashier" @selected(old('role', $user->role ?? 'cashier') === 'cashier')>Cashier / Staff</option>
                        <option value="owner" @selected(old('role', $user->role ?? '') === 'owner')>Owner</option>
                    </select>
                </div>

                <div>
                    <label for="userStatus">Status</label>
                    <select id="userStatus" name="is_active">
                        <option value="1" @selected(old('is_active', $user->is_active ?? 1) == 1)>Aktif</option>
                        <option value="0" @selected(old('is_active', $user->is_active ?? 1) == 0)>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a class="btn secondary" href="{{ route('users.index') }}">Batal</a>
                <button class="btn primary" type="submit">Simpan Pengguna</button>
            </div>
        </form>
    </div>
@endsection
