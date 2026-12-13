<?php

namespace App\Http\Controllers;

use App\Models\AlatMusik;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Menampilkan halaman utama (Overview & Flagship Showcase) Auralis Acoustics.
     */
    public function index(): View
    {
        $featuredProducts = AlatMusik::where('is_featured', true)->orderBy('id')->take(3)->get();

        $stats = [
            'total' => AlatMusik::count(),
            'tersedia' => AlatMusik::where('status', 'Tersedia')->count(),
            'dipakai' => AlatMusik::where('status', 'Dipakai')->count(),
            'perbaikan' => AlatMusik::where('status', 'Perbaikan')->count(),
        ];

        return view('public.index', compact('featuredProducts', 'stats'));
    }

    /**
     * Menampilkan halaman katalog lengkap produk audio (dan partial AJAX tanpa reload).
     */
    public function products(Request $request): View
    {
        $query = AlatMusik::query();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('nama_alat', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%");
            });
        }

        if ($jenis = trim((string) $request->query('jenis', ''))) {
            $query->where('jenis', $jenis);
        }

        if ($status = $request->query('status')) {
            if (in_array($status, AlatMusik::STATUS_OPTIONS, true)) {
                $query->where('status', $status);
            }
        }

        $sort = $request->query('sort', 'featured');
        match ($sort) {
            'price_asc' => $query->orderBy('harga', 'asc'),
            'price_desc' => $query->orderBy('harga', 'desc'),
            'latest' => $query->orderByDesc('id'),
            default => $query->orderByDesc('is_featured')->orderBy('id'),
        };

        $alatMusiks = $query->paginate(8)->withQueryString();
        $categories = AlatMusik::query()->select('jenis')->distinct()->orderBy('jenis')->pluck('jenis');

        if ($request->ajax() || $request->boolean('partial')) {
            return view('public._lineup', compact('alatMusiks', 'categories'));
        }

        return view('public.products', compact('alatMusiks', 'categories'));
    }

    /**
     * Menampilkan halaman spesifikasi & detail produk audio.
     */
    public function show(int $id): View
    {
        $alat = AlatMusik::findOrFail($id);

        $relatedProducts = AlatMusik::where('id', '!=', $alat->id)
            ->where(function ($q) use ($alat) {
                $q->where('jenis', $alat->jenis)->orWhere('is_featured', true);
            })
            ->take(4)
            ->get();

        return view('public.show', compact('alat', 'relatedProducts'));
    }
}
