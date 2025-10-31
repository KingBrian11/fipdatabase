@extends('layouts.app')

@section('title', 'Edit Data Dosen')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        {{-- Header --}}
        <div class="card-header bg-success text-dark d-flex justify-content-between align-items-center rounded-top-4">
            <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i> Edit Data Dosen</h5>
            <a href="{{ route('dosen.show', $dosen->id) }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('dosen.update', $dosen->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- NAV TABS --}}
                <ul class="nav nav-tabs mb-4" id="editDosenTabs" role="tablist">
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

                {{-- TAB CONTENT --}}
                <div class="tab-content" id="editDosenTabsContent">

                    {{-- TAB 1: Data Pribadi --}}
                    <div class="tab-pane fade show active" id="pribadi" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="{{ old('nama', $dosen->nama) }}" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">NIP</label>
                                <input type="text" name="nip" class="form-control" value="{{ old('nip', $dosen->nip) }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">NIDN</label>
                                <input type="text" name="nidn" class="form-control" value="{{ old('nidn', $dosen->nidn) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $dosen->tempat_lahir) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $dosen->tanggal_lahir) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Agama</label>
                                <input type="text" name="agama" class="form-control" value="{{ old('agama', $dosen->agama) }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $dosen->alamat) }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $dosen->telepon) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $dosen->email) }}">
                            </div>
                        </div>
                    </div>

                    {{-- TAB 2: Data Kepegawaian --}}
                    <div class="tab-pane fade" id="kepegawaian" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Pegawai</label>
                                <input type="text" name="status_pegawai" class="form-control" value="{{ old('status_pegawai', $dosen->status_pegawai) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">TMT PNS</label>
                                <input type="date" name="tmt_pns" class="form-control" value="{{ old('tmt_pns', $dosen->tmt_pns) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Golongan</label>
                                <input type="text" name="golongan" class="form-control" value="{{ old('golongan', $dosen->golongan) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">TMT Golongan</label>
                                <input type="date" name="tmt_golongan" class="form-control" value="{{ old('tmt_golongan', $dosen->tmt_golongan) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Masa Kerja</label>
                                <input type="text" name="masa_kerja" class="form-control" value="{{ old('masa_kerja', $dosen->masa_kerja) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Unit Kerja</label>
                                <input type="text" name="unit_kerja" class="form-control" value="{{ old('unit_kerja', $dosen->unit_kerja) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fakultas</label>
                                <input type="text" name="fakultas" class="form-control" value="{{ old('fakultas', $dosen->fakultas) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Program Studi / Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $dosen->jurusan) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Homebase</label>
                                <input type="text" name="homebase" class="form-control" value="{{ old('homebase', $dosen->homebase) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Keaktifan</label>
                                <select name="status" class="form-select">
                                    <option value="Aktif" {{ old('status', $dosen->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Tidak Aktif" {{ old('status', $dosen->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jabatan Fungsional</label>
                                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $dosen->jabatan) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">TMT Jabatan</label>
                                <input type="date" name="tmt_jabatan" class="form-control" value="{{ old('tmt_jabatan', $dosen->tmt_jabatan) }}">
                            </div>
                        </div>
                    </div>

                    {{-- TAB 3: Data Akademik --}}
                    <div class="tab-pane fade" id="akademik" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pendidikan Terakhir</label>
                                <input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bidang Studi</label>
                                <input type="text" name="bidang_studi" class="form-control" value="{{ old('bidang_studi', $dosen->bidang_studi) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Asal Perguruan Tinggi</label>
                                <input type="text" name="asal_pt" class="form-control" value="{{ old('asal_pt', $dosen->asal_pt) }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tahun Lulus</label>
                                <input type="text" name="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', $dosen->tahun_lulus) }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">No. SK Jabatan</label>
                                <input type="text" name="no_sk_jabatan" class="form-control" value="{{ old('no_sk_jabatan', $dosen->no_sk_jabatan) }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Link SINTA</label>
                                <input type="url" name="sinta" class="form-control" value="{{ old('sinta', $dosen->sinta) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BUTTON --}}
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
