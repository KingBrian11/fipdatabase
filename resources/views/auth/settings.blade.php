@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold text-success">Pengaturan Akun</h2>

    {{-- Ubah Password --}}
    <div class="card shadow-sm mb-4 border-0 rounded-3">
        <div class="card-header bg-success text-white fw-semibold">Ubah Password</div>
        <div class="card-body p-4">
            @if(session('success_password'))
                <div class="alert alert-success">{{ session('success_password') }}</div>
            @endif

            <form method="POST" action="{{ route('settings.updatePassword') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label fw-medium">Password Lama</label>
                    <input type="password" name="current_password" class="form-control" required>
                    @error('current_password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Password Baru</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success px-4">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Manajemen Pengguna (Role & Akses) --}}
    @if(auth()->user()->role === 'admin')
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white fw-semibold">Manajemen Pengguna</div>
        <div class="card-body p-4">
            @if(session('success_role'))
                <div class="alert alert-success">{{ session('success_role') }}</div>
            @endif
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
<th>Password</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\User::all() as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $user->role === 'admin' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($user->role) }}</span></td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('settings.updateRole', $user->id) }}" class="d-flex justify-content-center gap-2">
                                @csrf
                                <select name="role" class="form-select form-select-sm w-auto">
                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
