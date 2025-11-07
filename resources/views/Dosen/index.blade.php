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
  {{-- 🔹 Tombol Tambah & Upload hanya untuk Admin --}}
  @if(auth()->check() && auth()->user()->role === 'admin')
  <div class="d-flex flex-wrap gap-2 mb-3">

      {{-- Tombol Tambah Data --}}
      <a href="{{ route('dosen.create') }}" class="btn btn-success btn-sm d-flex align-items-center">
          <i class="bi bi-plus-circle me-1"></i> Tambah Data Dosen
      </a>

      {{-- Tombol Import Excel --}}
      <button type="button" class="btn btn-success btn-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#importModal">
          <i class="bi bi-file-earmark-excel me-1"></i> Import Excel
      </button>

      {{-- Tombol Export Excel --}}
      <a href="{{ route('dosen.export') }}" class="btn btn-outline-success btn-sm d-flex align-items-center">
          <i class="bi bi-download me-1"></i> Export Excel
      </a>
  </div>
  @endif
</div>

{{-- 🔸 Modal Import Excel --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-4 shadow-lg border-0">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="importModalLabel">
          <i class="bi bi-upload me-2"></i> Import Data Dosen
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ route('dosen.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="file" class="form-label fw-bold">Pilih File Excel</label>
            <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls" required>
            <div class="form-text">Hanya file .xlsx atau .xls yang diterima</div>
          </div>

          {{-- 🔹 Tombol Preview --}}
          <div class="d-flex justify-content-start mb-3">
            <button type="button" id="btnPreview" class="btn btn-outline-success btn-sm">
              <i class="bi bi-eye-fill me-1"></i> Preview Data
            </button>
          </div>

          {{-- ✅ Preview data sebelum import --}}
          <div id="previewArea" class="table-responsive d-none">
            <h6 class="fw-bold mt-3 mb-2">Preview Data:</h6>
            <table class="table table-bordered table-sm align-middle">
              <thead class="table-success">
                <tr>
                  <th>N0</th>
                  <th>Nama</th>
                  <th>NIP</th>
                  <th>Prodi</th>
                </tr>
              </thead>
              <tbody id="previewTable"></tbody>
            </table>
            {{-- 🔹 Tombol Navigasi Preview --}}
  <div class="d-flex justify-content-center align-items-center gap-2 mt-2"> 
    <button type="button" id="prevRow" class="btn btn-outline-success btn-sm">←</button>
    <span id="pageInfo" class="fw-bold small"></span>
    <button type="button" id="nextRow" class="btn btn-outline-success btn-sm">→</button>
  </div>
</div>
</div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-1"></i> Import
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- ✅ Alert sukses --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2 px-3 small mt-3" role="alert">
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

{{-- ✅ Script Preview Excel --}}
<script type="module">
document.addEventListener('DOMContentLoaded', () => {
  const btnPreview = document.getElementById('btnPreview');
  const fileInput = document.getElementById('file');
  const previewArea = document.getElementById('previewArea');
  const previewTable = document.getElementById('previewTable');
  const prevBtn = document.getElementById('prevRow');
  const nextBtn = document.getElementById('nextRow');
  const pageInfo = document.getElementById('pageInfo');

  let rows = [];
  let currentPage = 0;
  const perPage = 10;

  function normalizeKey(key) {
    if (!key) return '';
    return key.toString().toLowerCase()
      .replace(/\s+/g, '_')
      .replace(/[().-]/g, '')
      .trim();
  }

  function normalizeRow(row) {
    const normalized = {};
    for (const key in row) {
      const cleanKey = normalizeKey(key);
      normalized[cleanKey] = row[key];
    }

    // Alias mapping (supaya “Program Studi” / “Prodi” ke “jurusan”)
    if (normalized.program_studi && !normalized.jurusan) normalized.jurusan = normalized.program_studi;
    if (normalized.prodi && !normalized.jurusan) normalized.jurusan = normalized.prodi;

    return normalized;
  }

  function renderTable() {
    previewTable.innerHTML = '';
    const start = currentPage * perPage;
    const end = start + perPage;
    const pageData = rows.slice(start, end);

    pageData.forEach((row, index) => {
  const number = start + index + 1; // hitung nomor urut global
  previewTable.innerHTML += `
    <tr>
      <td>${number}</td>
      <td>${row.nama ?? '-'}</td>
      <td>${row.nip ?? '-'}</td>
      <td>${row.jurusan ?? '-'}</td>
    </tr>
  `;
});


    pageInfo.textContent = `Halaman ${currentPage + 1} dari ${Math.ceil(rows.length / perPage)}`;
    prevBtn.disabled = currentPage === 0;
    nextBtn.disabled = end >= rows.length;
  }

  btnPreview.addEventListener('click', async () => {
    const file = fileInput.files[0];
    previewTable.innerHTML = '';

    if (!file) {
      alert('⚠️ Silakan pilih file Excel terlebih dahulu.');
      return;
    }

    const reader = new FileReader();
    reader.onload = async (e) => {
      try {
        const XLSX = await import('https://cdn.sheetjs.com/xlsx-latest/package/xlsx.mjs');
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: 'array' });
        const sheet = workbook.Sheets[workbook.SheetNames[0]];

        // Normalisasi setiap baris
        const rawRows = XLSX.utils.sheet_to_json(sheet);
        rows = rawRows.map(normalizeRow);

        if (rows.length === 0) {
          previewTable.innerHTML = `<tr><td colspan="5" class="text-center text-muted">File kosong</td></tr>`;
        } else {
          currentPage = 0;
          renderTable();
        }

        previewArea.classList.remove('d-none');
      } catch (error) {
        console.error(error);
        alert('❌ Gagal membaca file Excel. Pastikan format sesuai.');
      }
    };

    reader.readAsArrayBuffer(file);
  });

  prevBtn.addEventListener('click', () => {
    if (currentPage > 0) {
      currentPage--;
      renderTable();
    }
  });

  nextBtn.addEventListener('click', () => {
    if ((currentPage + 1) * perPage < rows.length) {
      currentPage++;
      renderTable();
    }
  });
});
</script>

@endsection
