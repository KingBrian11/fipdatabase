@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
<style>
body {
    background-color: #f8faf9;
    font-family: "Inter", sans-serif;
}
.card {
    border: none;
    border-radius: 12px;
}
.btn-success {
    background: linear-gradient(90deg, #2ecc71, #27ae60);
    border: none;
    box-shadow: 0 2px 4px rgba(46,204,113,0.4);
    transition: all 0.2s;
}
.btn-success:hover {
    background: linear-gradient(90deg, #27ae60, #219150);
    transform: scale(1.03);
}
.table { border-radius: 10px; overflow: hidden; width: 100%; table-layout: fixed; font-size: 0.88rem; }
.table th { background: #16a34a !important; color: white !important; text-transform: uppercase; font-weight: 600; letter-spacing: 0.03em; text-align: center; }
.table td, .table th { text-overflow: ellipsis; white-space: nowrap; overflow: hidden; vertical-align: middle; }
.table th:nth-child(1), .table td:nth-child(1) { width: 3%; text-align:center; } 
.table th:nth-child(2), .table td:nth-child(2) { width: 18%; } 
.table th:nth-child(3), .table td:nth-child(3) { width: 10%; text-align:center; } 
.table th:nth-child(4), .table td:nth-child(4) { width: 12%; } 
.table th:nth-child(5), .table td:nth-child(5) { width: 7%; text-align:center; } 
.table th:nth-child(6), .table td:nth-child(6) { width: 8%; text-align:center;} 
.table th:nth-child(7), .table td:nth-child(7) { width: 6%; text-align:center;} 
.table th:nth-child(8), .table td:nth-child(8) { width: 22%; }
.table th:nth-child(9), .table td:nth-child(9) { width: 5%; text-align:center; }
.table th:nth-child(10), .table td:nth-child(10) { width: 8%; text-align:center; }
.table-hover tbody tr:hover { background-color: #e8f5e9 !important; }

.table-hover tbody tr:hover {
    background-color: #e8f5e9 !important;
}

/* PAGINATION MODERN */
.pagination {
    justify-content: center;
    margin-top: 1rem;
}
.pagination .page-item .page-link {
    border-radius: 8px;
    margin: 0 3px;
    color: #2c3e50;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    transition: 0.2s;
}
.pagination .page-item .page-link:hover {
    background-color: #2ecc71;
    color: white;
    border-color: #27ae60;
}
.pagination .active .page-link {
    background-color: #27ae60;
    color: white;
    border-color: #27ae60;
}

/* SMOOTH TRANSITION */
#tableContainer {
    transition: opacity 0.25s ease-in-out;
}
</style>

<div class="container-fluid">
    {{-- TOMBOL TAMBAH: Hanya Admin yang bisa melihat --}}
@if(auth()->check() && auth()->user()->role === 'admin')
    <a href="{{ route('dosen.create') }}" class="btn btn-success btn-sm mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Data Dosen
    </a>
@endif


    

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter --}}
<div class="card shadow-sm mb-3">
    <div class="card-body p-3">
        <form id="filterForm" method="GET" action="{{ route('dosen.index') }}" class="d-flex flex-wrap align-items-end gap-2 w-100">

            {{-- Filter Nama --}}
            <div class="flex-fill" style="min-width: 200px; max-width: 300px;">
                <label class="form-label form-label-sm fw-bold">Nama</label>
                <input type="text"
    name="nama"
    class="form-control form-control-sm"
    value="{{ request('nama') }}"
    placeholder="Cari nama dosen..."
    autocomplete="off">

            </div>


            <div class="flex-fill" style="min-width: 260px; max-width: 320px;">
    <label class="form-label form-label-sm fw-bold">Golongan</label>
    <select name="golongan" class="form-select form-select-sm auto-submit">
        <option value="">Semua Golongan</option>

        <optgroup label="GOLONGAN IV">
            <option value="IV/a - Pembina" {{ request('golongan') == 'IV/a - Pembina' ? 'selected' : '' }}>IV/a - Pembina</option>
            <option value="IV/b - Pembina Tingkat I" {{ request('golongan') == 'IV/b - Pembina Tingkat I' ? 'selected' : '' }}>IV/b - Pembina Tingkat I</option>
            <option value="IV/c - Pembina Utama Muda" {{ request('golongan') == 'IV/c - Pembina Utama Muda' ? 'selected' : '' }}>IV/c - Pembina Utama Muda</option>
            <option value="IV/d - Pembina Utama Madya" {{ request('golongan') == 'IV/d - Pembina Utama Madya' ? 'selected' : '' }}>IV/d - Pembina Utama Madya</option>
            <option value="IV/e - Pembina Utama" {{ request('golongan') == 'IV/e - Pembina Utama' ? 'selected' : '' }}>IV/e - Pembina Utama</option>
        </optgroup>

        <optgroup label="GOLONGAN III">
            <option value="III/a - Penata Muda" {{ request('golongan') == 'III/a - Penata Muda' ? 'selected' : '' }}>III/a - Penata Muda</option>
            <option value="III/b - Penata Muda Tingkat I" {{ request('golongan') == 'III/b - Penata Muda Tingkat I' ? 'selected' : '' }}>III/b - Penata Muda Tingkat I</option>
            <option value="III/c - Penata" {{ request('golongan') == 'III/c - Penata' ? 'selected' : '' }}>III/c - Penata</option>
            <option value="III/d - Penata Tingkat I" {{ request('golongan') == 'III/d - Penata Tingkat I' ? 'selected' : '' }}>III/d - Penata Tingkat I</option>
        </optgroup>

        <optgroup label="GOLONGAN II">
            <option value="II/a - Pengatur Muda" {{ request('golongan') == 'II/a - Pengatur Muda' ? 'selected' : '' }}>II/a - Pengatur Muda</option>
            <option value="II/b - Pengatur Muda Tingkat I" {{ request('golongan') == 'II/b - Pengatur Muda Tingkat I' ? 'selected' : '' }}>II/b - Pengatur Muda Tingkat I</option>
            <option value="II/c - Pengatur" {{ request('golongan') == 'II/c - Pengatur' ? 'selected' : '' }}>II/c - Pengatur</option>
            <option value="II/d - Pengatur Tingkat I" {{ request('golongan') == 'II/d - Pengatur Tingkat I' ? 'selected' : '' }}>II/d - Pengatur Tingkat I</option>
        </optgroup>

        <optgroup label="GOLONGAN I">
            <option value="I/a - Juru Muda" {{ request('golongan') == 'I/a - Juru Muda' ? 'selected' : '' }}>I/a - Juru Muda</option>
            <option value="I/b - Juru Muda Tingkat I" {{ request('golongan') == 'I/b - Juru Muda Tingkat I' ? 'selected' : '' }}>I/b - Juru Muda Tingkat I</option>
            <option value="I/c - Juru" {{ request('golongan') == 'I/c - Juru' ? 'selected' : '' }}>I/c - Juru</option>
            <option value="I/d - Juru Tingkat I" {{ request('golongan') == 'I/d - Juru Tingkat I' ? 'selected' : '' }}>I/d - Juru Tingkat I</option>
        </optgroup>
    </select>
</div>

            {{-- Filter Jabatan --}}
            <div class="flex-fill" style="min-width: 200px; max-width: 300px;">
                <label class="form-label form-label-sm fw-bold">Jabatan</label>
                <select name="jabatan" class="form-select form-select-sm auto-submit">
                    <option value="">Semua</option>
                    <option value="Tenaga Pengajar" {{ request('jabatan')=='Tenaga Pengajar'?'selected':'' }}>Tenaga Pengajar</option>
                    <option value="Asisten Ahli" {{ request('jabatan')=='Asisten Ahli'?'selected':'' }}>Asisten Ahli</option>
                    <option value="Lektor" {{ request('jabatan')=='Lektor'?'selected':'' }}>Lektor</option>
                    <option value="Lektor Kepala" {{ request('jabatan')=='Lektor Kepala'?'selected':'' }}>Lektor Kepala</option>
                    <option value="Guru Besar" {{ request('jabatan')=='Guru Besar'?'selected':'' }}>Guru Besar</option>
                </select>
            </div>

            {{-- Filter Jurusan --}}
            <div class="flex-fill" style="min-width: 250px; max-width: 350px;">
                <label class="form-label form-label-sm fw-bold">Jurusan</label>
                <select name="jurusan" class="form-select form-select-sm auto-submit">
                    <option value="">Semua Jurusan</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j }}" {{ request('jurusan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status --}}
<div class="flex-fill" style="min-width: 200px; max-width: 200px;">
    <label class="form-label form-label-sm fw-bold">Status</label>
    <select name="status" class="form-select form-select-sm auto-submit">
        <option value="">Semua</option>
        <option value="Aktif" {{ request('status')=='Aktif'?'selected':'' }}>Aktif</option>
        <option value="Non Aktif" {{ request('status')=='Non Aktif'?'selected':'' }}>Non Aktif</option>
        <option value="Pensiun" {{ request('status')=='Pensiun'?'selected':'' }}>Pensiun</option>
    </select>
</div>

        </form>
    </div>
</div>


    {{-- Table + Pagination --}}
    <div id="tableContainer" class="table-transition">
         @include('dosen.partials.table', ['dosen' => $dosen])
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("filterForm");
    const nameInput = form.querySelector('input[name="nama"]');
    const selectInputs = form.querySelectorAll(".auto-submit");
    const tableContainer = document.querySelector("#tableContainer");
    let typingTimer;

    // Bikin URL dinamis sesuai filter
    function buildUrl(extra = "") {
        const params = new URLSearchParams(new FormData(form));
        return `{{ route('dosen.index') }}?${params.toString()}${extra}`;
    }

    // Load tabel via AJAX
    function loadTable(url) {
        tableContainer.style.opacity = "0.5";
        fetch(url, { headers: { "X-Requested-With": "XMLHttpRequest" } })
            .then(res => res.text())
            .then(html => {
                tableContainer.innerHTML = html;
                attachPagination(); // reattach pagination
                tableContainer.style.opacity = "1";
            })
            .catch(err => console.error("Fetch error:", err));
    }

    // Re-attach pagination link event
    function attachPagination() {
        document.querySelectorAll(".pagination a").forEach(link => {
            link.addEventListener("click", e => {
                e.preventDefault();
                const url = link.getAttribute("href");
                if (url) loadTable(url);
            });
        });
    }

    // Filter realtime nama
    nameInput.addEventListener("keyup", () => {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => loadTable(buildUrl()), 400);
    });

    nameInput.addEventListener("keydown", e => {
        if (e.key === "Enter") e.preventDefault();
    });

    // Filter dropdown auto-load
    selectInputs.forEach(sel => {
        sel.addEventListener("change", () => loadTable(buildUrl()));
    });

    attachPagination();
});
</script>

<script>
    const ctx = document.getElementById('pieChart').getContext('2d');
    const data = {
        labels: {!! json_encode($jafungCounts->keys()) !!},
        datasets: [{
            data: {!! json_encode($jafungCounts->values()) !!},
            backgroundColor: [
                '#3498db',
                '#2ecc71',
                '#f1c40f',
                '#e67e22',
                '#9b59b6'
            ],
            borderWidth: 1
        }]
    };

    new Chart(ctx, {
        type: 'pie',
        data: data,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                title: {
                    display: true,
                    text: 'Komposisi Jabatan Fungsional Dosen'
                }
            }
        }
    });
</script>

@endsection
