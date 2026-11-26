@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Manajemen Pengguna & Hak Akses (RBAC)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Pengguna Sistem</h4>
        <small class="text-muted">Kelola akun pegawai, pembagian peran hak akses (Admin, Gudang, Kurir, Manajer)</small>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Tambah Pengguna Baru
    </a>
</div>

<div class="card stat-card bg-white">
    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0">
            <thead>
                <tr>
                    <th>Nama Pengguna</th>
                    <th>Alamat Email</th>
                    <th>Peran / Role</th>
                    <th>No. Telepon</th>
                    <th class="text-center">Status</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td class="fw-bold text-dark">
                            {{ $u->name }}
                            @if($u->id === auth()->id())
                                <span class="badge bg-light text-primary border ms-1">Akun Anda</span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge bg-danger">Administrator</span>
                            @elseif($u->role === 'staff_gudang')
                                <span class="badge bg-success">Staff Gudang</span>
                            @elseif($u->role === 'kurir')
                                <span class="badge bg-warning text-dark">Kurir</span>
                            @elseif($u->role === 'manajer')
                                <span class="badge bg-primary">Manajer Operasional</span>
                            @endif
                        </td>
                        <td>{{ $u->phone ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge {{ $u->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary' }}">
                                {{ $u->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
