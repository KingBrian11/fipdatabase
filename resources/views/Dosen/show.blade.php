@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        {{-- Header --}}
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-person-vcard-fill me-2"></i> Detail Dosen
            </h5>
            <div class="d-flex gap-2">
                <a href="{{ route('dosen.edit', $dosen->id) }}" class="btn btn-light btn-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <a href="{{ route('dosen.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        {{-- Body --}}
        <div class="card-body p-4">
            {{-- Tabs --}}
            <ul class="nav nav-tabs mb-4" id="dosenTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pribadi-tab" data-bs-toggle="tab" data-bs-target="#pribadi" type="button" role="tab">
                        <i class="bi bi-person-fill me-1"></i> Data Pribadi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kepegawaian-tab" data-bs-toggle="tab" data-bs-target="#kepegawaian" type="button" role="tab">
                        <i class="bi bi-briefcase-fill me-1"></i> Data Kepegawaian
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="akademik-tab" data-bs-toggle="tab" data-bs-target="#akademik" type="button" role="tab">
                        <i class="bi bi-mortarboard-fill me-1"></i> Data Akademik
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="dosenTabContent">
                {{-- Data Pribadi --}}
                <div class="tab-pane fade show active" id="pribadi" role="tabpanel">
                    <table class="table table-sm table-hover align-middle">
                        <tr><th width="30%">Nama Lengkap</th><td>: {{ $dosen->nama }}</td></tr>
                        <tr><th>NIP</th><td>: {{ $dosen->nip ?? '-' }}</td></tr>
                        <tr><th>NIDN</th><td>: {{ $dosen->nidn ?? '-' }}</td></tr>
                        <tr>
                            <th>Tempat, Tanggal Lahir</th>
                            <td>
                                : {{ $dosen->tempat_lahir ?? '-' }},
                                {{ $dosen->tanggal_lahir ? \Carbon\Carbon::parse($dosen->tanggal_lahir)->format('d M Y') : '-' }}
                            </td>
                        </tr>
                        <tr><th>Jenis Kelamin</th><td>: {{ $dosen->jenis_kelamin ?? '-' }}</td></tr>
                        <tr><th>Agama</th><td>: {{ $dosen->agama ?? '-' }}</td></tr>
                        <tr><th>Alamat</th><td>: {{ $dosen->alamat ?? '-' }}</td></tr>
                        <tr><th>No. Telepon</th><td>: {{ $dosen->telepon ?? '-' }}</td></tr>
                        <tr><th>Email</th><td>: {{ $dosen->email ?? '-' }}</td></tr>
                    </table>
                </div>

                {{-- Data Kepegawaian --}}
                <div class="tab-pane fade" id="kepegawaian" role="tabpanel">
                    <table class="table table-sm table-hover align-middle">
                        <tr><th width="30%">Status Pegawai</th><td>: {{ $dosen->status_pegawai ?? '-' }}</td></tr>
                        <tr>
                            <th>TMT PNS / Tetap</th>
                            <td>: {{ $dosen->tmt_pns ? \Carbon\Carbon::parse($dosen->tmt_pns)->format('d M Y') : '-' }}</td>
                        </tr>
                        <tr><th>Golongan / Pangkat</th><td>: {{ $dosen->golongan ?? '-' }}</td></tr>
                        <tr>
                            <th>TMT Golongan</th>
                            <td>: {{ $dosen->tmt_golongan ? \Carbon\Carbon::parse($dosen->tmt_golongan)->format('d M Y') : '-' }}</td>
                        </tr>
                        <tr><th>Masa Kerja</th><td>: {{ $dosen->masa_kerja ?? '-' }}</td></tr>
                        <tr><th>Jabatan Fungsional</th><td>: {{ $dosen->jabatan ?? '-' }}</td></tr>
                        <tr>
                            <th>TMT Jabatan</th>
                            <td>: {{ $dosen->tmt_jabatan ? \Carbon\Carbon::parse($dosen->tmt_jabatan)->format('d M Y') : '-' }}</td>
                        </tr>
                        <tr><th>No SK Jabatan</th><td>: {{ $dosen->no_sk_jabatan ?? '-' }}</td></tr>
                        <tr><th>Unit Kerja</th><td>: {{ $dosen->unit_kerja ?? '-' }}</td></tr>
                        <tr><th>Fakultas</th><td>: {{ $dosen->fakultas ?? '-' }}</td></tr>
                        <tr><th>Program Studi</th><td>: {{ $dosen->jurusan ?? '-' }}</td></tr>
                        <tr><th>Homebase</th><td>: {{ $dosen->homebase ?? '-' }}</td></tr>
                        <tr>
                            <th>Status Keaktifan</th>
                            <td>
                                <span class="badge {{ $dosen->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    : {{ $dosen->status ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>

                {{-- Data Akademik --}}
                <div class="tab-pane fade" id="akademik" role="tabpanel">
                    <table class="table table-sm table-hover align-middle">
                        <tr><th width="30%">Pendidikan Terakhir</th><td>: {{ $dosen->pendidikan_terakhir ?? '-' }}</td></tr>
                        <tr><th>Bidang Studi</th><td>: {{ $dosen->bidang_studi ?? '-' }}</td></tr>
                        <tr><th>Asal Perguruan Tinggi</th><td>: {{ $dosen->asal_pt ?? '-' }}</td></tr>
                        <tr><th>Tahun Lulus</th><td>: {{ $dosen->tahun_lulus ?? '-' }}</td></tr>
                        <tr>
                            <th>Profil SINTA</th>
                            <td>:
                                @if (!empty($dosen->sinta))
                                    <a href="{{ $dosen->sinta }}" target="_blank" class="text-success text-decoration-none">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Profil
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Updated --}}
            <div class="text-end text-muted mt-3">
                <small>
                    Diperbarui terakhir:
                    {{ $dosen->updated_at ? \Carbon\Carbon::parse($dosen->updated_at)->format('d M Y H:i') : '-' }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
