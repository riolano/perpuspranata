@extends('layouts.app')

@section('title', 'Admin - Manajemen Anggota')

@section('content')
<div class="container-lg">
    <div class="row mb-4">
        <div class="col-lg-12">
            <h1 class="h3 mb-0" style="color: #1a1f36; font-weight: 700;">
                <i class="fas fa-users"></i> Manajemen Anggota
            </h1>
            <p class="text-muted">Lihat daftar anggota dan atur peran mereka.</p>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-body">
            @if($users->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-user-friends" style="font-size: 3rem; color: #ccc; opacity: 0.5;"></i>
                    <p class="text-muted mt-3">Belum ada anggota di perpustakaan.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>Tanggal Bergabung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $user->role === 'admin' ? 'primary' : 'secondary' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td>
                                        <form action="{{ route('admin.members.update', $user) }}" method="POST" class="d-inline me-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="role" value="{{ $user->role === 'admin' ? 'user' : 'admin' }}">
                                            <button type="submit" class="btn btn-sm btn-outline-{{ $user->role === 'admin' ? 'secondary' : 'primary' }}">
                                                <i class="fas fa-user-cog"></i> {{ $user->role === 'admin' ? 'Turunkan' : 'Jadikan Admin' }}
                                            </button>
                                        </form>
                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('admin.members.destroy', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus anggota ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <nav class="mt-4">
                    {{ $users->links('pagination::bootstrap-5') }}
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
