<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TanamanController extends Controller
{
    /**
     * Tampilkan daftar seluruh data tanaman.
     */
    public function index(): View
    {
        $tanaman = Tanaman::query()
            ->latest('id_tanaman')
            ->get();

        return view('tanaman.index', compact('tanaman'));
    }

    /**
     * Tampilkan form tambah data tanaman.
     */
    public function create(): View
    {
        return view('tanaman.create', [
            'jenisList' => Tanaman::JENIS,
        ]);
    }

    /**
     * Simpan data tanaman baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        $validated['gambar'] = $this->uploadGambar($request);

        Tanaman::create($validated);

        return redirect()
            ->route('tanaman.index')
            ->with('success', 'Data tanaman berhasil ditambahkan.');
    }

    /**
     * Tampilkan form ubah data tanaman.
     */
    public function edit(Tanaman $tanaman): View
    {
        return view('tanaman.edit', [
            'tanaman' => $tanaman,
            'jenisList' => Tanaman::JENIS,
        ]);
    }

    /**
     * Perbarui data tanaman yang sudah ada.
     */
    public function update(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules(true),
            $this->messages(),
            $this->attributes()
        );

        if ($request->hasFile('gambar')) {
            $gambarBaru = $this->uploadGambar($request);
            $this->hapusGambar($tanaman->gambar);
            $validated['gambar'] = $gambarBaru;
        } else {
            unset($validated['gambar']);
        }

        $tanaman->update($validated);

        return redirect()
            ->route('tanaman.index')
            ->with('success', 'Data tanaman berhasil diperbarui.');
    }

    /**
     * Hapus data tanaman beserta file gambarnya.
     */
    public function destroy(Tanaman $tanaman): RedirectResponse
    {
        $this->hapusGambar($tanaman->gambar);
        $tanaman->delete();

        return redirect()
            ->route('tanaman.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }

    /**
     * Unduh laporan data tanaman dalam format PDF.
     */
    public function exportPdf(): Response
    {
        $data = Tanaman::query()
            ->orderBy('id_tanaman')
            ->get();

        $pdf = Pdf::loadView('tanaman.pdf', compact('data'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-tanaman-kebun.pdf');
    }

    /**
     * Aturan validasi form tanaman.
     */
    private function rules(bool $isUpdate = false): array
    {
        return [
            'nama_tanaman' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(Tanaman::JENIS)],
            'umur' => ['required', 'integer', 'min:1', 'max:36500'],
            'lokasi_penanaman' => ['required', 'string', 'max:100'],
            'jenis_perawatan' => ['required', 'string', 'max:255'],
            'gambar' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ];
    }

    /**
     * Pesan error validasi berbahasa Indonesia.
     */
    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal 2 MB.',
            'max.numeric' => ':attribute maksimal :max.',
            'min.numeric' => ':attribute minimal :min.',
            'integer' => ':attribute harus berupa angka bulat.',
            'in' => 'Pilihan :attribute tidak valid.',
            'image' => 'File :attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus JPG, JPEG, atau PNG.',
        ];
    }

    /**
     * Nama field yang ramah dibaca pada pesan error.
     */
    private function attributes(): array
    {
        return [
            'nama_tanaman' => 'Nama tanaman',
            'jenis' => 'Jenis tanaman',
            'umur' => 'Umur tanaman',
            'lokasi_penanaman' => 'Lokasi penanaman',
            'jenis_perawatan' => 'Jenis perawatan',
            'gambar' => 'Gambar tanaman',
        ];
    }

    /**
     * Simpan file gambar ke public/uploads/tanaman.
     */
    private function uploadGambar(Request $request): string
    {
        $targetDir = public_path('uploads/tanaman');
        File::ensureDirectoryExists($targetDir);

        $file = $request->file('gambar');
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = time() . '_' . Str::random(6) . '.' . $extension;
        $file->move($targetDir, $filename);

        return $filename;
    }

    /**
     * Hapus file gambar lama dari folder publik jika ada.
     */
    private function hapusGambar(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $path = public_path('uploads/tanaman/' . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
