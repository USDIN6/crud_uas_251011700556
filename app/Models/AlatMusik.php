<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Model produk audio Auralis Acoustics.
 */
class AlatMusik extends Model
{
    public const KONDISI_OPTIONS = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

    public const STATUS_OPTIONS = ['Tersedia', 'Dipakai', 'Perbaikan'];

    public const JENIS_SUGGESTIONS = [
        'Headphones',
        'Soundbar',
        'Studio Monitor',
        'DAC & Amplifier',
        'Condenser Mic',
        'Subwoofer',
        'True Wireless',
        'Audio Interface',
    ];

    protected $table = 'alat_musiks';

    protected $fillable = [
        'gambar',
        'nama_alat',
        'jenis',
        'kondisi',
        'status',
        'merk',
        'harga',
        'tagline',
        'deskripsi',
        'spesifikasi',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * URL gambar produk (mendukung storage:link lokal, aset statis katalog, maupun route media).
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            if (file_exists(public_path('storage/' . $this->gambar))) {
                return asset('storage/' . $this->gambar);
            }

            $catalogFallback = 'images/catalog/' . basename($this->gambar);
            if (file_exists(public_path($catalogFallback))) {
                return asset($catalogFallback);
            }

            if (Storage::disk('public')->exists($this->gambar)) {
                return url('/media?path=' . urlencode($this->gambar));
            }
        }

        return asset('images/placeholder-alat.svg');
    }

    /**
     * Format harga dalam Rupiah.
     */
    public function formattedHarga(): string
    {
        return 'Rp ' . number_format($this->harga ?? 0, 0, ',', '.');
    }

    /**
     * Label status komersial untuk tampilan storefront publik.
     */
    public function commercialStatusLabel(): string
    {
        return match ($this->status) {
            'Tersedia' => 'In Stock',
            'Dipakai' => 'Limited Demo',
            'Perbaikan' => 'Pre-Order',
            default => $this->status,
        };
    }

    /**
     * Label grade produk komersial untuk storefront publik.
     */
    public function commercialGradeLabel(): string
    {
        return match ($this->kondisi) {
            'Baik' => 'Brand New',
            'Rusak Ringan' => 'Open Box',
            'Rusak Berat' => 'Certified Refurb',
            default => $this->kondisi,
        };
    }

    /**
     * Mengurai teks spesifikasi (format "Kunci: Nilai" per baris) menjadi array.
     *
     * @return array<string, string>
     */
    public function parsedSpecs(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->spesifikasi) ?: [];
        $specs = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || ! str_contains($trimmed, ':')) {
                continue;
            }
            [$key, $value] = array_map('trim', explode(':', $trimmed, 2));
            if ($key !== '' && $value !== '') {
                $specs[$key] = $value;
            }
        }

        return $specs;
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Tersedia' => 'badge-soft-success',
            'Dipakai' => 'badge-soft-warning',
            'Perbaikan' => 'badge-soft-danger',
            default => 'badge-soft-accent',
        };
    }

    public function kondisiBadgeClass(): string
    {
        return match ($this->kondisi) {
            'Baik' => 'badge-soft-accent',
            'Rusak Ringan' => 'badge-soft-warning',
            'Rusak Berat' => 'badge-soft-danger',
            default => 'badge-soft-accent',
        };
    }
}
