@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
/* 🌈 Gradasi Tombol */
.btn-gradient {
    background: linear-gradient(90deg, #008d00ff, #24c44cff);
    color: white;
    border: none;
    transition: all 0.3s ease;
}



.header-content {
    position: relative;
    z-index: 2;
    padding: 0.5rem 1rem;
    background: rgba(0, 0, 0, 0.4); /* transparan gelap */
    border-radius: 0.5rem;
}
.header-content h4{
    color: #fff;
}

.header-content p {
    color: #fff;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.6);
}

.lt{
    color: #ff0000ff;
    font: bold;
}

</style>
<div class="container py-4">

    {{-- Header --}}
<div class="user-card position-relative overflow-hidden rounded-4 shadow-sm p-4 mb-4 d-flex justify-content-between align-items-center text-white"
     style="background: linear-gradient(135deg, rgba(31, 187, 114, 0.9), rgba(0,0,0,0.6)), 
            url('{{ asset('assets/images/header-bg.png') }}') center/cover no-repeat;
            backdrop-filter: blur(6px); border: 1px solid rgba(255,255,255,0.2);">

    <div class="d-flex align-items-center">
        <!-- Foto Profil -->
        <div class="position-relative me-3">
            <img src="{{ auth()->user()?->profile_photo ? asset(auth()->user()->profile_photo) : 'https://via.placeholder.com/85' }}" 
                 class="rounded-circle border border-3 border-light shadow-sm" 
                 style="width:85px; height:85px; object-fit:cover;" 
                 alt="Profile">
        </div>

        <!-- Nama & Info -->
        <div>
            <h4 class="fw-bold mb-1">Halo, {{ optional(auth()->user())->name ?? 'Tamu' }}</h4>
            <p class="mb-0 small">
                <span class="fw-semibold text-capitalize">{{ optional(auth()->user())->role ?? 'Guest' }}</span> |
                <span class="fw-semibold">
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
            </p>
            <small class="fst-italic opacity-75">Melesat Bersama untuk UPI Gemilang </small>
        </div>
    </div>

    <!-- Tombol Kelola -->
    <a href="{{ route('profile.edit') }}" 
       class="btn btn-light fw-semibold px-4 py-2 rounded-3 d-flex align-items-center gap-2 shadow-sm hover-scale"
       style="transition: all 0.3s;">
        <i class="bi bi-gear-fill"></i> Kelola Profil
    </a>
</div>



    {{-- Statistik Utama --}}
    <div class="row g-3 mb-4">
        @php
            $stats = [
                ['title' => 'Total Dosen', 'value' => $totalDosen ?? 0, 'icon' => 'people-fill', 'color' => 'text-primary'],
                ['title' => 'Total Staf Tata Usaha', 'value' => $jumlahTataUsaha ?? 0, 'icon' => 'person-workspace', 'color' => 'text-success'],
                ['title' => 'Total Studi Lanjut Aktif', 'value' => $totalStudiAktif ?? 0, 'icon' => 'mortarboard-fill', 'color' => 'text-info', 'id' => 'studiAktifValue'],
                ['title' => 'Dalam Negeri', 'value' => $jumlahDalam ?? 0, 'icon' => 'geo-alt-fill', 'color' => 'text-warning'],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-md-3 col-6" id="{{ $stat['id'] ?? '' }}">
            <div class="card bg-body-tertiary shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-{{ $stat['icon'] }} fs-1 me-3 {{ $stat['color'] }}"></i>
                    <div>
                        <p class="text-muted mb-1 fw-semibold small">{{ $stat['title'] }}</p>
                        <h4 class="fw-bold mb-0 {{ $stat['color'] }}">{{ $stat['value'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- 📊 Grafik Utama --}}
    <div class="row g-4 mb-5">
        {{-- Line Chart --}}
        <div class="col-md-8">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-header bg-primary text-white fw-bold text-center py-2">
                    Tren Dosen & Tendik Mulai & Sedang Studi per Tahun
                </div>
                <div class="card-body" style="height: 350px;">
                    <canvas id="trenChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Pie Chart Komposisi Jafung --}}
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-header bg-success text-white fw-bold text-center py-2">
                    Komposisi Jabatan Fungsional Dosen
                </div>
                <div class="card-body">
                    <canvas id="pieChart" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Studi Lanjut Dalam & Luar Negeri --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-info text-white fw-bold text-center py-2">
            Studi Lanjut Dalam & Luar Negeri
        </div>
        <div class="card-body text-center">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold">Studi Lanjut Dalam Negeri</h5>
                    <h2 class="text-primary fw-bold">{{ $jumlahDalam ?? 0 }}</h2>
                    <p class="text-muted">Jumlah dosen studi lanjut di dalam negeri</p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Studi Lanjut Luar Negeri</h5>
                    <h2 class="text-success fw-bold">{{ $jumlahLuar ?? 0 }}</h2>
                    <p class="text-muted">Jumlah dosen studi lanjut di luar negeri</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal List Dosen --}}
<div class="modal fade" id="modalDosen" tabindex="-1" aria-labelledby="modalDosenLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDosenLabel">Daftar Dosen</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="listDosen"></div>
    </div>
  </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const tahun = {!! json_encode($tahun ?? []) !!};
const jumlahMulaiStudi = {!! json_encode($jumlahMulaiStudi ?? []) !!};
const jumlahSedangStudi = {!! json_encode($jumlahSedangStudi ?? []) !!};
const dosenMulaiPerTahun = {!! json_encode($dosenMulaiPerTahun ?? (object)[]) !!};
const dosenSedangPerTahun = {!! json_encode($dosenSedangPerTahun ?? (object)[]) !!};

// === LINE CHART (Cepat & Aman) ===
new Chart(document.getElementById('trenChart'), {
    type: 'line',
    data: {
        labels: tahun,
        datasets: [
            {
                label: 'Mulai Studi',
                data: jumlahMulaiStudi,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.2)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#007bff'
            },
            {
                label: 'Sedang Studi',
                data: jumlahSedangStudi,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.2)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#28a745'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: true } },
        onClick: function(evt, elements) {
            if (elements.length > 0) {
                const datasetIndex = elements[0].datasetIndex;
                const index = elements[0].index;
                const tahunKlik = tahun[index];
                const status = datasetIndex === 0 ? 'mulai' : 'sedang';

                document.getElementById('modalDosenLabel').innerText =
                    status === 'mulai'
                        ? `Dosen & Tendik yang Mulai Studi Tahun ${tahunKlik}`
                        : `Dosen & Tendik yang Sedang Studi Tahun ${tahunKlik}`;

                document.getElementById('listDosen').innerHTML = `
                    <div class="text-center py-3">
                        <div class="spinner-border text-success"></div>
                        <p class="text-muted mt-2">Memuat data...</p>
                    </div>`;

                fetch(`/studi_lanjut/by-tahun/${tahunKlik}?status=${status}`)
                    .then(res => res.json())
                    .then(data => {
                        if (!data || data.length === 0) {
                            document.getElementById('listDosen').innerHTML =
                                `<p class="text-muted text-center mb-0">Tidak ada data untuk tahun ${tahunKlik}.</p>`;
                            return;
                        }

                        // Buat list cepat tanpa encode nama
                        const list = data.map(d => `
                            <li class="d-flex justify-content-between align-items-center border-bottom py-1">
                                <span>${d.nama}</span>
                                <a href="/studi_lanjut/${d.id}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </li>
                        `).join('');

                        document.getElementById('listDosen').innerHTML =
                            `<ul class="list-unstyled">${list}</ul>`;
                    })
                    .catch(() => {
                        document.getElementById('listDosen').innerHTML =
                            `<p class="text-danger text-center mb-0">Gagal memuat data. Coba lagi nanti.</p>`;
                    });

                new bootstrap.Modal(document.getElementById('modalDosen')).show();
            }
        }
    }
});


// === PIE CHART ===
const jafungLabels = {!! json_encode($jafungCounts->keys() ?? []) !!};
const jafungData = {!! json_encode($jafungCounts->values() ?? []) !!};
const totalDosen = {{ $totalDosen ?? 1 }};

const pieCtx = document.getElementById('pieChart');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: jafungLabels,
        datasets: [{
            data: jafungData,
            backgroundColor: ['#4e79a7', '#f28e2b', '#e15759', '#76b7b2', '#59a14f', '#edc949', '#af7aa1'],
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        const value = ctx.parsed;
                        const percent = ((value / totalDosen) * 100).toFixed(1);
                        return `${ctx.label}: ${value} orang (${percent}%)`;
                    }
                }
            }
        },
        onClick: function(evt, elements) {
            if (elements.length > 0) {
                const index = elements[0].index;
                const jabatan = jafungLabels[index];

                document.getElementById('modalDosenLabel').innerText = `Daftar Dosen - ${jabatan}`;
                document.getElementById('listDosen').innerHTML = `
                    <div class="text-center py-3">
                        <div class="spinner-border text-success"></div>
                        <p class="text-muted mt-2">Memuat data...</p>
                    </div>`;

                fetch(`/dosen/by-jabatan/${encodeURIComponent(jabatan)}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data.length === 0) {
                            document.getElementById('listDosen').innerHTML =
                                `<p class="text-muted text-center mb-0">Tidak ada dosen dengan jabatan ${jabatan}.</p>`;
                        } else {
                            const list = data.map(d => `
                                <li class="d-flex justify-content-between align-items-center border-bottom py-1">
                                    <span>${d.nama}</span>
                                    <a href="/dosen/${d.id}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </li>
                            `).join('');
                            document.getElementById('listDosen').innerHTML = `<ul class="list-unstyled">${list}</ul>`;
                        }
                    });
                new bootstrap.Modal(document.getElementById('modalDosen')).show();
            }
        }
    }
});
</script>

<script>
function updateStudiAktif() {
    fetch('/api/studi-lanjut-aktif')
        .then(r => r.json())
        .then(data => {
            const elem = document.querySelector('#studiAktifValue h4');
            if (elem) elem.textContent = data.total;
        });
}
updateStudiAktif();
setInterval(updateStudiAktif, 10000);
</script>

@endsection
