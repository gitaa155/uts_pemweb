@extends('layouts.utama')

@section('isi')
<div class="row row-cols-1 row-cols-md-3 g-3">

    {{-- Kartu tambah --}}
    <div class="col">
        <div class="card h-100 border-0 shadow-sm">
            <a href="{{ route('mahasiswa.create') }}" class="card-body d-flex align-items-center justify-content-center text-decoration-none" title="Tambah biodata">
                <div class="ratio ratio-1x1 w-25">
                    <span class="rounded-circle bg-success bg-gradient text-white d-flex align-items-center justify-content-center display-1">+</span>
                </div>
            </a>
        </div>
    </div>

    {{-- Kartu biodata --}}
    @foreach ($daftar as $m)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="ratio ratio-1x1">
                    <img src="{{ asset('foto/' . $m->foto) }}" class="card-img-top object-fit-cover" alt="Foto {{ $m->nama }}">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">{{ $m->nama }}</h5>
                    <p class="card-text small text-secondary">{{ $m->deskripsi }}</p>

                    <div class="mt-auto border-top pt-3 d-flex gap-2">
                        <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('mahasiswa.destroy', $m) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus biodata ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection
