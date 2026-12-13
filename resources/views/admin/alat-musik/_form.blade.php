@php
    $isEdit = isset($alatMusik);
    $kondisiOptions = [
        'Baik' => 'Brand New (Baik)',
        'Rusak Ringan' => 'Open Box (Rusak Ringan)',
        'Rusak Berat' => 'Certified Refurb (Rusak Berat)',
    ];
    $statusOptions = [
        'Tersedia' => 'In Stock (Tersedia)',
        'Dipakai' => 'Limited Demo (Dipakai)',
        'Perbaikan' => 'Pre-Order (Perbaikan)',
    ];
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <x-ui.input
            name="nama_alat"
            label="Model Produk"
            :value="$alatMusik->nama_alat ?? ''"
            placeholder="Contoh: Auralis One ANC"
            required
        />
    </div>

    <div class="col-md-3">
        <x-ui.input
            name="merk"
            label="Brand / Seri"
            :value="$alatMusik->merk ?? 'Auralis'"
            placeholder="Contoh: Auralis"
            required
        />
    </div>

    <div class="col-md-3">
        <x-ui.input
            type="number"
            name="harga"
            label="Harga (IDR)"
            :value="$alatMusik->harga ?? ''"
            min="0"
            step="1000"
            placeholder="5990000"
            required
        />
    </div>

    <div class="col-md-4">
        <x-ui.input
            name="jenis"
            label="Kategori"
            list="daftar-jenis"
            :value="$alatMusik->jenis ?? ''"
            placeholder="Contoh: Headphones, Soundbar"
            required
        />
        <datalist id="daftar-jenis">
            @foreach (\App\Models\AlatMusik::JENIS_SUGGESTIONS as $suggestion)
                <option value="{{ $suggestion }}">
            @endforeach
        </datalist>
    </div>

    <div class="col-md-4">
        <x-ui.select
            name="kondisi"
            label="Grade Unit"
            :options="$kondisiOptions"
            :value="$alatMusik->kondisi ?? ''"
            placeholder="-- Pilih Grade --"
            required
        />
    </div>

    <div class="col-md-4">
        <x-ui.select
            name="status"
            label="Ketersediaan"
            :options="$statusOptions"
            :value="$alatMusik->status ?? ''"
            placeholder="-- Pilih Status --"
            required
        />
    </div>

    <div class="col-12">
        <x-ui.input
            name="tagline"
            label="Tagline Singkat"
            :value="$alatMusik->tagline ?? ''"
            placeholder="Contoh: Planar-magnetic clarity with adaptive silence."
        />
    </div>

    <div class="col-md-6">
        <x-ui.textarea
            name="deskripsi"
            label="Deskripsi Produk"
            :value="$alatMusik->deskripsi ?? ''"
            placeholder="Jelaskan keunggulan akustik, desain, dan kegunaan produk..."
        />
    </div>

    <div class="col-md-6">
        <x-ui.textarea
            name="spesifikasi"
            label="Spesifikasi Teknis"
            :value="$alatMusik->spesifikasi ?? ''"
            class="font-mono small"
            placeholder="Driver: 45mm Planar Magnetic&#10;Respon Frekuensi: 10 Hz - 48 kHz&#10;Konektivitas: Bluetooth 5.4, USB-C"
        >
            <x-slot:labelSuffix>
                <span class="text-muted small fw-normal">(format <code>Nama: Nilai</code> per baris)</span>
            </x-slot:labelSuffix>
        </x-ui.textarea>
    </div>

    <div class="col-12">
        <div class="form-check">
            <input
                type="checkbox"
                class="form-check-input"
                id="is_featured"
                name="is_featured"
                value="1"
                {{ old('is_featured', $alatMusik->is_featured ?? false) ? 'checked' : '' }}
            >
            <label class="form-check-label fw-semibold" for="is_featured">
                Tampilkan di Flagship Bento Showcase (Halaman Utama)
            </label>
        </div>
    </div>

    <div class="col-12">
        <x-ui.input
            type="file"
            name="gambar"
            :label="$isEdit ? 'Foto Produk (kosongkan jika tidak ingin mengubah foto)' : 'Foto Produk'"
            :required="! $isEdit"
            accept="image/jpeg,image/png,image/webp"
            help="Format: JPG, JPEG, PNG, WEBP. Ukuran maksimal 2 MB."
        />

        @if ($isEdit && $alatMusik->gambar)
            <div class="mt-3">
                <div class="small text-muted mb-1">Foto saat ini:</div>
                <img
                    src="{{ $alatMusik->gambar_url }}"
                    alt="{{ $alatMusik->nama_alat }}"
                    class="rounded border"
                    style="max-height: 160px; object-fit: cover; background: #fff; border-color: var(--border) !important;"
                >
            </div>
        @endif
    </div>
</div>

<div class="d-flex gap-2 mt-4 pt-3 border-top" style="border-color: var(--border) !important;">
    <x-ui.button type="submit">
        <i class="bi bi-save me-1"></i> Simpan Produk
    </x-ui.button>
    <x-ui.button variant="outline" :href="route('admin.alat-musik.index')">
        <i class="bi bi-x-circle me-1"></i> Batal
    </x-ui.button>
</div>
