@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
    <div class="page-head">
        <div>
            <h1>Manajemen Pengguna</h1>
            <p class="muted">Kelola akun owner dan staff kasir gerai Sabana.</p>
        </div>
        <a class="btn primary" href="{{ route('users.create') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Pengguna
        </a>
    </div>

    <div class="panel">
        <form class="filters filters-inline" method="GET" action="{{ route('users.index') }}">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nama atau username...">
            <button class="btn secondary" type="submit">Cari</button>
            @if(request('search'))
                <a class="btn secondary" href="{{ route('users.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th style="width:110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <b>{{ $u->name }}</b>
                                @if($u->email)
                                    <small>{{ $u->email }}</small>
                                @endif
                            </td>
                            <td>{{ $u->username }}</td>
                            <td>
                                <span class="tag">{{ $u->role === 'owner' ? 'Owner' : 'Cashier / Staff' }}</span>
                            </td>
                            <td>
                                <span class="status {{ $u->is_active ? 'completed' : 'cancelled' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="action-icon-btn" href="{{ route('users.edit', $u) }}" title="Edit pengguna" aria-label="Edit {{ $u->name }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirmDelete()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon-btn danger" title="Hapus pengguna" aria-label="Hapus {{ $u->name }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Pengguna tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
@endsection
