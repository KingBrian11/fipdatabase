@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-success fw-bold">Profil Saya</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white fw-bold">Edit Profil</div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
                @csrf

                {{-- Foto Profil --}}
                <div class="mb-4 text-center">
                    <img id="preview" src="{{ $user->profile_photo ?? 'https://via.placeholder.com/120' }}" 
                         class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover; border:3px solid #28a745;">
                    <div>
                        <label class="btn btn-outline-success btn-sm">
                            Ubah Foto
                            <input type="file" name="profile_photo" class="d-none" accept="image/*" onchange="openCropper(event)">
                        </label>
                        @error('profile_photo')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email (tidak bisa diubah)</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>

                {{-- Role --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Role</label>
                    <input type="text" class="form-control" value="{{ $user->role }}" disabled>
                </div>

                {{-- Password Baru --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kata Sandi Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru">
                </div>

                <button type="submit" class="btn btn-success w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

{{-- Modal Cropper --}}
<div class="modal fade" id="cropperModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Sesuaikan Foto Profil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="cropperImage" style="max-width:100%; border-radius:50%;">
        <p class="small text-muted mt-2">Geser atau scroll untuk menyesuaikan posisi dan zoom. Foto akan diupload otomatis.</p>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.js"></script>

<script>
let cropper;

function openCropper(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        const image = document.getElementById('cropperImage');
        image.src = e.target.result;

        if(cropper) cropper.destroy();
        cropper = new Cropper(image, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 1,
            movable: true,
            zoomable: true,
            rotatable: true,
            scalable: true
        });

        // tampilkan modal cropper
        const modal = new bootstrap.Modal(document.getElementById('cropperModal'));
        modal.show();

        // upload otomatis setelah 1 detik
        setTimeout(cropAndUpload, 1000);
    };
    reader.readAsDataURL(file);
}

function cropAndUpload(){
    if(!cropper) return;

    const canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
    canvas.toBlob((blob)=>{
        const formData = new FormData();
        formData.append('profile_photo', blob, 'profile.jpg');
        formData.append('_token', '{{ csrf_token() }}');

        fetch('{{ route("profile.update") }}', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                document.getElementById('preview').src = data.photo_url;
                bootstrap.Modal.getInstance(document.getElementById('cropperModal')).hide();
            } else {
                alert('Upload gagal');
            }
        })
        .catch(err => console.error(err));
    });
}
</script>
@endsection
