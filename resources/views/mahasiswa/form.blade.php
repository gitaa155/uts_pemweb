@extends('layouts.utama')

@section('isi')
@php $edit = $mahasiswa->exists; @endphp
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">{{ $edit ? 'Edit' : 'Tambah' }} Biodata</h4>

                <form action="{{ $edit ? route('mahasiswa.update', $mahasiswa) : route('mahasiswa.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($edit)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $mahasiswa->nama) }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" id="nim" name="nim" class="form-control @error('nim') is-invalid @enderror"
                               value="{{ old('nim', $mahasiswa->nim) }}" required>
                        @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $mahasiswa->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        @if ($edit)
                            <div class="mb-2">
                                <img src="{{ asset('foto/' . $mahasiswa->foto) }}" class="img-thumbnail w-25" alt="Foto saat ini">
                            </div>
                        @endif
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp"
                               class="form-control @error('foto') is-invalid @enderror" {{ $edit ? '' : 'required' }}>
                        <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.{{ $edit ? ' Kosongkan jika tidak diganti.' : '' }}</div>
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
