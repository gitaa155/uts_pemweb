<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    // Daftar kartu biodata
    public function index(): View
    {
        return view('mahasiswa.index', [
            'daftar' => Mahasiswa::orderBy('id')->get(),
        ]);
    }

    // Form tambah
    public function create(): View
    {
        return view('mahasiswa.form', ['mahasiswa' => new Mahasiswa()]);
    }

    // Simpan data baru
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(null));
        $data['foto'] = $this->simpanFoto($request);

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')
            ->with('sukses', 'Biodata berhasil ditambahkan.');
    }

    // Form edit
    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.form', ['mahasiswa' => $mahasiswa]);
    }

    // Simpan perubahan
    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $data = $request->validate($this->aturan($mahasiswa));

        if ($request->hasFile('foto')) {
            $this->hapusFoto($mahasiswa->foto);
            $data['foto'] = $this->simpanFoto($request);
        } else {
            unset($data['foto']);
        }

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
            ->with('sukses', 'Biodata berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $this->hapusFoto($mahasiswa->foto);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('sukses', 'Biodata berhasil dihapus.');
    }

    // ---------- bantuan ----------

    private function aturan(?Mahasiswa $mahasiswa): array
    {
        return [
            'nama'      => ['required', 'string', 'max:100'],
            'nim'       => ['required', 'string', 'max:20', 'unique:mahasiswa,nim,' . ($mahasiswa?->id ?? 'NULL')],
            'deskripsi' => ['required', 'string', 'max:500'],
            'foto'      => [$mahasiswa ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function simpanFoto(Request $request): string
    {
        $file = $request->file('foto');
        $nama = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('foto'), $nama);

        return $nama;
    }

    private function hapusFoto(?string $nama): void
    {
        if ($nama && is_file(public_path('foto/' . $nama))) {
            unlink(public_path('foto/' . $nama));
        }
    }
}
