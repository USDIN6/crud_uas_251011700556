# UI Component Architecture Plan — Auralis Acoustics (Blade UI ala shadcn/ui)

Dokumen ini adalah rencana refaktor arsitektur tampilan agar seluruh elemen antarmuka di project Laravel `crud_uas_251011700556` tersusun rapi sebagai komponen reusable di folder `resources/views/components/ui/` (dipanggil dengan sintaks `<x-ui.* />`, mirip pola **shadcn/ui**).

> **Referensi Design System:** Aturan palet, tipografi, kontras, dan anti-pattern merujuk pada [design-system/auralis-acoustics/MASTER.md](../design-system/auralis-acoustics/MASTER.md) (dihasilkan oleh skill `ui-ux-pro-max`) serta token CSS ArtCraft Dark pada [public/css/theme.css](../public/css/theme.css).

---

## 1. Mengapa Pola Komponen Ala shadcn/ui di Laravel Blade?

Di React/Next.js, `shadcn/ui` menaruh komponen dasar yang bisa dimodifikasi penuh di folder `components/ui/`. Di Laravel 13, mekanisme bawaan **Anonymous Blade Components** mendukung pola yang sama persis tanpa library tambahan:

- File di `resources/views/components/ui/button.blade.php` otomatis bisa dipanggil dari Blade mana pun dengan tag `<x-ui.button>...</x-ui.button>`.
- Properti komponen didefinisikan eksplisit lewat `@props([...])` sehingga mudah dipelajari pemula.
- Atribut HTML tambahan (`id`, `class`, `data-*`, `aria-*`) diteruskan otomatis lewat `$attributes->merge([...])`.
- Konten di dalam tag diteruskan melalui `$slot` atau named slot (`<x-slot:actions>`).

---

## 2. Design Tokens & Aturan UI/UX Pro Max yang Dipertahankan

Seluruh komponen wajib mematuhi aturan berikut agar konsisten, aksesibel, dan tetap lolos checklist:

| Aspek | Aturan Wajib |
|---|---|
| **Palet & Kontras** | Background `#0B0B0C`, Surface `#131316`, Elevated `#1B1B20`, Teks Utama `#F8FAFC`, Teks Sekunder `#B6B6C2` (kontras >= 4.5:1), Aksen `#8B5CF6` / `#C4B5FD`, Panggung Foto Produk `#FFFFFF`. |
| **Tipografi** | `Space Grotesk` untuk heading, `Inter` untuk body text, `JetBrains Mono` untuk label bernomor (`01 /`), SKU, dan harga. |
| **Ikon** | Wajib menggunakan SVG / Bootstrap Icons (`<i class="bi ...">`), dilarang memakai emoji sebagai ikon UI. |
| **Interaksi** | Elemen klik wajib memiliki `cursor: pointer`, transisi halus `150–350ms` (`cubic-bezier(.22, 1, .36, 1)`), dan focus ring terlihat untuk navigasi keyboard. |
| **Motion** | Hormati `@media (prefers-reduced-motion: reduce)`; hindari animasi tak terbatas (*infinite*) pada elemen dekoratif. |
| **Responsif** | Aman pada lebar `375px`, `768px`, `1024px`, dan `1440px` tanpa horizontal scroll. |

---

## 3. Struktur Folder Target (`resources/views/components/ui/`)

```text
resources/views/
└── components/
    └── ui/
        ├── alert.blade.php            # Flash alert sukses & daftar error validasi
        ├── badge.blade.php            # Pill status (In Stock, Limited Demo, Pre-Order) & grade
        ├── button.blade.php           # Tombol / link seragam (primary, outline, accent, success, danger)
        ├── card.blade.php             # Wrapper kartu ArtCraft (opsi spotlight cursor glow)
        ├── drawer.blade.php           # Slide-over offcanvas reusable (Audio Bag)
        ├── filter-pill.blade.php      # Pill filter kategori AJAX
        ├── input.blade.php            # Form input + label + required + error + aria-invalid
        ├── product-card.blade.php     # Kartu produk audio (Bento, Katalog, Related)
        ├── section-header.blade.php   # Header section bernomor (01 / FLAGSHIP, dll.)
        ├── select.blade.php           # Select dropdown + label + error
        ├── spec-table.blade.php       # Tabel key-value spesifikasi produk & detail admin
        ├── stat-card.blade.php        # Kartu angka statistik dengan animasi data-count
        ├── stepper.blade.php          # Progress 4 tahap pelacakan pesanan (/track)
        ├── textarea.blade.php         # Textarea + label + error
        └── toast.blade.php            # Notifikasi melayang bawah kanan
```

---

## 4. Spesifikasi Props Tiap Komponen (Cheat Sheet Belajar)

### A. Primitives (Dasar)

1. **`<x-ui.button>`** (`ui/button.blade.php`)
   - **Props:** `variant` (`primary | outline | accent | success | danger`), `size` (`sm | md | lg`), `href` (`null|string`), `arrow` (`false|bool`), `type` (`button|submit`).
   - **Perilaku:** Jika `href` diisi, otomatis merender `<a href="...">`; jika tidak, merender `<button type="...">`. Jika `arrow="true"`, otomatis menyisipkan ikon panah `.btn-arrow` yang bergeser 4px saat hover.

2. **`<x-ui.badge>`** (`ui/badge.blade.php`)
   - **Props:** `variant` (`accent | success | warning | danger | neutral`), `dot` (`false|bool`).
   - **Perilaku:** Saat `dot="true"`, merender `.status-pill` dengan titik indikator warna status di samping teks.

3. **`<x-ui.card>`** (`ui/card.blade.php`)
   - **Props:** `spotlight` (`false|bool`), `padding` (`p-3 | p-4 | p-0`).
   - **Perilaku:** Jika `spotlight="true"`, memakai kelas `.art-card` (cursor-tracking violet border glow); jika `false`, memakai `.card` biasa.

4. **`<x-ui.input>`, `<x-ui.select>`, `<x-ui.textarea>`**
   - **Props:** `name`, `label`, `value` (`''`), `type` (`text`), `required` (`false`), `help` (`null`), `options` (`[]` untuk select).
   - **Perilaku:** Otomatis menangani `old($name, $value)`, class `@error($name) is-invalid @enderror`, atribut aksesibilitas `aria-invalid="true"` + `aria-describedby`, serta menampilkan pesan error di bawah field.

5. **`<x-ui.alert>`** (`ui/alert.blade.php`)
   - **Props:** `type` (`success | danger`), `dismissible` (`true`).
   - **Perilaku:** Dipakai di halaman login, checkout drawer, dan layout admin.

---

### B. Domain & Composite Components (Auralis Acoustics)

6. **`<x-ui.section-header>`** (`ui/section-header.blade.php`)
   - **Props:** `number` (`01 /`), `eyebrow`, `title`, `subtitle` (`null`), `center` (`false`).
   - **Slot opsional:** `actions` (untuk tombol/link kanan seperti `BROWSE ALL PRODUCTS ->`).

7. **`<x-ui.product-card>`** (`ui/product-card.blade.php`)
   - **Props:** `product` (`App\Models\AlatMusik`), `index` (`0`), `codePrefix` (`null`, mis. `01` untuk Bento atau `null` untuk SKU `AU-001`), `bentoHero` (`false`, memakai rasio stage `16/10`), `compact` (`false`, untuk section *Related Products*).
   - **Kegunaan:** Menghilangkan duplikasi HTML kartu produk di 4 tempat sekaligus (`public/index`, `public/_lineup`, `public/show`, dan pencarian).

8. **`<x-ui.stat-card>`** (`ui/stat-card.blade.php`)
   - **Props:** `label`, `value`, `subtitle` (`null`), `color` (`default | success | warning | danger | accent`), `delay` (`0`), `animate` (`true`).
   - **Kegunaan:** Menggantikan markup kartu statistik di Hero Landing Page dan Admin Console.

9. **`<x-ui.spec-table>`** (`ui/spec-table.blade.php`)
   - **Props:** `rows` (`array` pasangan `[label => value]`).
   - **Kegunaan:** Dipakai di halaman detail produk publik (`/products/{id}`) dan halaman detail admin (`/admin/alat-musik/{id}`).

10. **`<x-ui.stepper>`** (`ui/stepper.blade.php`)
    - **Props:** `steps` (`array`), `currentStatus` (`string`).
    - **Kegunaan:** Menampilkan progress 4 tahap (`Order Placed` -> `Confirmed & QC` -> `In Transit` -> `Delivered`) di `/track`.

---

## 5. Contoh Nyata (Cara Pakai Setelah Refaktor)

### Contoh Definisi `resources/views/components/ui/button.blade.php`
```blade
@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'arrow' => false,
])

@php
    $variantClass = match ($variant) {
        'outline' => 'btn-outline-light',
        'accent'  => 'btn-outline-accent',
        'success' => 'btn-success',
        'danger'  => 'btn-danger',
        default   => 'btn-primary',
    };
    $sizeClass = match ($size) {
        'sm' => 'btn-sm',
        'lg' => 'btn-lg',
        default => '',
    };
    $classes = trim("btn {$variantClass} {$sizeClass}" . ($arrow ? ' btn-arrow' : ''));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if ($arrow)<i class="bi bi-arrow-right ms-1"></i>@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if ($arrow)<i class="bi bi-arrow-right ms-1"></i>@endif
    </button>
@endif
```

### Contoh Pemanggilan di View (Bersih & Mudah Dibaca)
```blade
<x-ui.section-header
    number="01 /"
    eyebrow="FLAGSHIP ARCHITECTURE"
    title="Sculpted hardware for studio and home cinema."
>
    <x-slot:actions>
        <x-ui.button variant="accent" size="sm" :href="route('public.products')" arrow>
            Browse All Products
        </x-ui.button>
    </x-slot:actions>
</x-ui.section-header>

<div class="row g-4">
    @foreach ($featuredProducts as $product)
        <div class="{{ $loop->first ? 'col-lg-6' : 'col-md-6 col-lg-3' }}">
            <x-ui.product-card
                :product="$product"
                :index="$loop->index"
                :bento-hero="$loop->first"
            />
        </div>
    @endforeach
</div>
```

---

## 6. Roadmap Implementasi Bertahap

### Fase 1 — Komponen Primitives (`ui/button`, `ui/badge`, `ui/card`, `ui/alert`, `ui/stat-card`, `ui/section-header`)
- Buat 6 komponen dasar di `resources/views/components/ui/`.
- Terapkan di `public/index.blade.php` (Hero stats, Bento header, Engineering header, CTA).

### Fase 2 — Komponen Katalog & Produk (`ui/product-card`, `ui/filter-pill`, `ui/spec-table`)
- Ganti markup kartu produk berulang di `public/index.blade.php`, `public/_lineup.blade.php`, dan `public/show.blade.php` dengan `<x-ui.product-card />`.
- Ganti tabel spesifikasi di `public/show.blade.php` dan `admin/alat-musik/show.blade.php` dengan `<x-ui.spec-table />`.
- Uji pagination & filter AJAX di `/products` untuk memastikan event `data-add-to-bag` dan spotlight glow tetap aktif setelah partial swap.

### Fase 3 — Komponen Form, Drawer & Pelacakan (`ui/input`, `ui/select`, `ui/textarea`, `ui/drawer`, `ui/toast`, `ui/stepper`)
- Rapikan form admin (`admin/alat-musik/_form.blade.php`), form login (`auth/login.blade.php`), dan form checkout di `layouts/public.blade.php`.
- Ekstrak progress tracker di `public/track.blade.php` menjadi `<x-ui.stepper />`.

### Fase 4 — Verifikasi Akhir
- Pastikan seluruh aturan UAS (`01`–`11`) dan fitur publik (`Overview`, `Products` tanpa reload, `Lacak Pesanan`, checkout `Audio Bag`, tanpa tombol login publik, akses admin lewat `/admin`, serta `Export PDF`) tetap berjalan 100%.
- Jalankan `php artisan view:clear` dan `php artisan test` serta cek tampilan di lebar `375px`, `768px`, `1024px`, dan `1440px`.
