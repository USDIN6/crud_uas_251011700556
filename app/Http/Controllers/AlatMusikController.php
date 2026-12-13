<?php

namespace App\Http\Controllers;

use App\Models\AlatMusik;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlatMusikController extends Controller
{
    /**
     * Menampilkan katalog manajemen produk audio di panel admin.
     */
    public function index(): View
    {
        $alatMusiks = AlatMusik::orderByDesc('id')->get();

        $stats = [
            'total' => $alatMusiks->count(),
            'tersedia' => $alatMusiks->where('status', 'Tersedia')->count(),
            'orders_pending' => Order::where('status', 'Pending')->count(),
            'catalog_value' => $alatMusiks->sum('harga'),
        ];

        return view('admin.alat-musik.index', compact('alatMusiks', 'stats'));
    }

    /**
     * Menampilkan form tambah produk audio baru.
     */
    public function create(): View
    {
        return view('admin.alat-musik.create');
    }

    /**
     * Menyimpan produk audio baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAlatMusik($request);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('uploads', 'public');
        }

        AlatMusik::create($data);

        return redirect()
            ->route('admin.alat-musik.index')
            ->with('success', 'Produk audio berhasil ditambahkan ke katalog.');
    }

    /**
     * Menampilkan detail satu produk audio di panel admin.
     */
    public function show(AlatMusik $alatMusik): View
    {
        return view('admin.alat-musik.show', compact('alatMusik'));
    }

    /**
     * Menampilkan form edit produk audio.
     */
    public function edit(AlatMusik $alatMusik): View
    {
        return view('admin.alat-musik.edit', compact('alatMusik'));
    }

    /**
     * Memperbarui data produk audio yang sudah ada.
     */
    public function update(Request $request, AlatMusik $alatMusik): RedirectResponse
    {
        $data = $this->validateAlatMusik($request, true);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('gambar')) {
            if ($alatMusik->gambar) {
                Storage::disk('public')->delete($alatMusik->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('uploads', 'public');
        } else {
            unset($data['gambar']);
        }

        $alatMusik->update($data);

        return redirect()
            ->route('admin.alat-musik.index')
            ->with('success', 'Produk audio berhasil diperbarui.');
    }

    /**
     * Menghapus produk audio beserta file gambarnya.
     */
    public function destroy(AlatMusik $alatMusik): RedirectResponse
    {
        if ($alatMusik->gambar) {
            Storage::disk('public')->delete($alatMusik->gambar);
        }

        $alatMusik->delete();

        return redirect()
            ->route('admin.alat-musik.index')
            ->with('success', 'Produk audio berhasil dihapus.');
    }

    /**
     * Mengekspor katalog produk audio ke format PDF.
     */
    public function exportPdf(): Response
    {
        $data = AlatMusik::orderBy('id')->get();

        $pdf = Pdf::loadView('admin.alat-musik.pdf', compact('data'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('auralis-product-catalog-' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Memvalidasi input produk audio dengan pesan berbahasa Indonesia.
     */
    private function validateAlatMusik(Request $request, bool $isUpdate = false): array
    {
        $gambarRule = $isUpdate
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $request->validate([
            'gambar' => $gambarRule,
            'nama_alat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:255'],
            'kondisi' => ['required', Rule::in(AlatMusik::KONDISI_OPTIONS)],
            'status' => ['required', Rule::in(AlatMusik::STATUS_OPTIONS)],
            'merk' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'spesifikasi' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['nullable', 'boolean'],
        ], [
            'gambar.required' => 'Foto produk wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_alat.required' => 'Nama model produk wajib diisi.',
            'jenis.required' => 'Kategori produk wajib diisi.',
            'kondisi.required' => 'Grade / kondisi unit wajib dipilih.',
            'kondisi.in' => 'Pilihan grade / kondisi tidak valid.',
            'status.required' => 'Status ketersediaan wajib dipilih.',
            'status.in' => 'Pilihan status tidak valid.',
            'merk.required' => 'Brand / seri wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'harga.min' => 'Harga tidak boleh bernilai negatif.',
        ]);
    }
}
