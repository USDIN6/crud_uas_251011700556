<?php

namespace Database\Seeders;

use App\Models\AlatMusik;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class AlatMusikSeeder extends Seeder
{
    /**
     * Mengisi katalog produk audio Auralis Acoustics dengan foto ilustrasi vektor gelap.
     */
    public function run(): void
    {
        $products = [
            [
                'nama_alat' => 'Auralis One ANC',
                'jenis' => 'Headphones',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 5990000,
                'tagline' => 'Planar-magnetic clarity with adaptive silence.',
                'deskripsi' => 'Headphone flagship nirkabel dengan driver planar-magnetic 45mm, peredam bising adaptif generasi terbaru, dan dukungan audio spasial head-tracking beresolusi tinggi.',
                'spesifikasi' => "Driver: 45mm Planar Magnetic\nRespon Frekuensi: 10 Hz – 48 kHz\nANC: Hybrid Adaptive (-46 dB)\nBaterai: Hingga 45 jam (ANC aktif)\nKonektivitas: Bluetooth 5.4 Lossless, USB-C Audio, 3.5mm",
                'is_featured' => true,
                'shape' => 'headphones',
            ],
            [
                'nama_alat' => 'Auralis CinemaBar Atmos',
                'jenis' => 'Soundbar',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 14500000,
                'tagline' => 'True 7.1.4 spatial projection from one sculpted bar.',
                'deskripsi' => 'Soundbar sinematik dengan 11 transduser presisi dan kalibrasi ruangan akustik otomatis untuk menghadirkan panggung suara 3D seluas bioskop di ruang keluarga.',
                'spesifikasi' => "Konfigurasi: 7.1.4 Channel Spatial\nTotal Output: 520W RMS Class-D\nFormat Audio: Dolby Atmos, DTS:X, Hi-Res PCM\nKalibrasi: Auto Room Acoustic Mapping\nPort: HDMI eARC, Optical, Wi-Fi 6, AirPlay 2",
                'is_featured' => true,
                'shape' => 'soundbar',
            ],
            [
                'nama_alat' => 'Auralis Reference M8',
                'jenis' => 'Studio Monitor',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 11200000,
                'tagline' => 'Flat-response bi-amped monitors for critical mastering.',
                'deskripsi' => 'Monitor studio aktif dua arah dengan woofer aramid-kevlar 8 inci dan tweeter waveguide aluminium untuk akurasi fase dan detail transien tanpa pewarnaan.',
                'spesifikasi' => "Transduser: 8\" Kevlar Woofer + 1\" Waveguide Tweeter\nRespon Frekuensi: 34 Hz – 28 kHz (±1.5 dB)\nAmplifikasi: 180W Bi-Amped per unit\nSPL Maksimum: 114 dB\nInput: Balanced XLR, TRS 1/4\", AES/EBU",
                'is_featured' => true,
                'shape' => 'monitors',
            ],
            [
                'nama_alat' => 'Auralis Core DAC-1',
                'jenis' => 'DAC & Amplifier',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 7850000,
                'tagline' => 'Dual-mono 32-bit DAC and discrete Class-A headphone stage.',
                'deskripsi' => 'Konverter digital-ke-analog desktop berarsitektur dual-mono dengan potensiometer aluminium presisi CNC serta distorsi ultra-rendah untuk headphone impedansi tinggi.',
                'spesifikasi' => "Chipset DAC: Dual ES9039PRO Reference\nResolusi: PCM 768kHz / DSD512 Native\nTHD+N: 0.00012% (-118 dB)\nOutput Headphone: 4.4mm Pentaconn & 6.35mm\nDaya Output: 3.8W @ 32 Ohm",
                'is_featured' => false,
                'shape' => 'dac',
            ],
            [
                'nama_alat' => 'Auralis Vox Studio Pro',
                'jenis' => 'Condenser Mic',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 4650000,
                'tagline' => 'Ultra-low self-noise large diaphragm vocal condenser.',
                'deskripsi' => 'Mikrofon kondensor diafragma besar berlapis emas 24K yang dirancang khusus untuk vokal studio, podcast profesional, dan perekaman instrumen akustik.',
                'spesifikasi' => "Kapsul: 34mm Gold-Sputtered Condenser\nPola Polar: Cardioid\nSelf-Noise: 4 dBA ultra-senyap\nMax SPL: 142 dB\nAksesori: Shock Mount Aluminium & Pop Shield",
                'is_featured' => false,
                'shape' => 'microphone',
            ],
            [
                'nama_alat' => 'Auralis Pulse Sub-10',
                'jenis' => 'Subwoofer',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 9400000,
                'tagline' => 'Force-cancelling dual drivers with zero cabinet vibration.',
                'deskripsi' => 'Subwoofer nirkabel arsitektural berteknologi dual force-cancelling yang menghasilkan dentuman sub-bass hingga 22 Hz tanpa getaran bodi maupun distorsi kabinet.',
                'spesifikasi' => "Driver: Dual 10\" Force-Cancelling Woofers\nRespon Frekuensi: 22 Hz – 180 Hz\nDaya Puncak: 450W Class-D\nPairing: Ultra-Low Latency 5GHz Wireless / RCA\nDimensi: 360 x 360 x 380 mm",
                'is_featured' => false,
                'shape' => 'subwoofer',
            ],
            [
                'nama_alat' => 'Auralis Air Buds Pro',
                'jenis' => 'True Wireless',
                'kondisi' => 'Baik',
                'status' => 'Dipakai',
                'merk' => 'Auralis',
                'harga' => 3490000,
                'tagline' => 'Studio-tuned acoustic IEMs with lossless wireless link.',
                'deskripsi' => 'Earbud true wireless ringkas dengan dual balanced-armature + dynamic driver hibrida serta casing aluminium matte untuk mendengarkan musik lossless di mana saja.',
                'spesifikasi' => "Driver: 10mm Dynamic + Dual Balanced Armature\nCodec: aptX Lossless, LDAC, AAC\nKetahanan: IP55 Tahan Air & Debu\nBaterai Total: 32 jam dengan charging case\nPengisian: USB-C Fast Charge & Qi Wireless",
                'is_featured' => false,
                'shape' => 'earbuds',
            ],
            [
                'nama_alat' => 'Auralis Matrix 8i8',
                'jenis' => 'Audio Interface',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 8900000,
                'tagline' => 'Zero-latency DSP mixing with 8 transparent preamps.',
                'deskripsi' => 'Audio interface 8-in/8-out bertenaga DSP internal untuk produser dan studio rekaman, dilengkapi preamp transparan 76 dB dan cincin indikator gain presisi.',
                'spesifikasi' => "Konversi: 32-Bit / 384 kHz AD/DA\nPreamp Mikrofon: 4x Ultra-Linear (76 dB Gain)\nI/O: 8 Analog In, 8 Analog Out, ADAT Optical\nLatensi: 1.4ms Round-Trip via USB-C\nMonitoring: Dual Independent Headphone Amp",
                'is_featured' => false,
                'shape' => 'interface',
            ],
            [
                'nama_alat' => 'Auralis Stage S2',
                'jenis' => 'Studio Monitor',
                'kondisi' => 'Rusak Ringan',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 6750000,
                'tagline' => 'Compact coaxial reference monitors (Certified Open-Box).',
                'deskripsi' => 'Monitor desktop koaksial ringkas berakurasi tinggi untuk meja produksi minimalis. Unit ini merupakan stok Open-Box tersertifikasi dengan garansi resmi penuh.',
                'spesifikasi' => "Driver: 5.25\" Coaxial Point-Source\nRespon Frekuensi: 45 Hz – 24 kHz\nAmplifikasi: 120W Class-AB\nKonektivitas: TRS Balanced, USB-C Direct\nKelengkapan: Kabel daya, isolator busa, garansi 2 tahun",
                'is_featured' => false,
                'shape' => 'monitors',
            ],
            [
                'nama_alat' => 'Auralis Spatial Sphere',
                'jenis' => 'Soundbar',
                'kondisi' => 'Baik',
                'status' => 'Perbaikan',
                'merk' => 'Auralis',
                'harga' => 18900000,
                'tagline' => '360° omnidirectional acoustic sculpture — next batch pre-order.',
                'deskripsi' => 'Speaker akustik omnidireksional berbentuk monolit kaca-aluminium dengan penyebaran gelombang suara 360 derajat yang mengisi ruangan secara merata dari segala sudut.',
                'spesifikasi' => "Arsitektur: 360° Waveguide Omnidirectional\nDriver: 6 Mid-Tweeter + 1 Down-Firing 8\" Woofer\nDaya Output: 600W DSP Controlled\nStreaming: Tidal Connect, Spotify Lossless, Roon Ready\nEstimasi Pengiriman: Batch Q1",
                'is_featured' => false,
                'shape' => 'subwoofer',
            ],
        ];

        AlatMusik::truncate();

        foreach ($products as $index => $item) {
            $num = $index + 1;
            $filename = "uploads/auralis-{$num}.png";
            $assetPath = database_path("seeders/assets/auralis-{$num}.png");

            if (file_exists($assetPath)) {
                Storage::disk('public')->put($filename, file_get_contents($assetPath));
            } else {
                $filename = "uploads/auralis-{$num}.svg";
                $this->createStudioHardwareSvg($filename, $item['shape']);
            }

            AlatMusik::create([
                'gambar' => $filename,
                'nama_alat' => $item['nama_alat'],
                'jenis' => $item['jenis'],
                'kondisi' => $item['kondisi'],
                'status' => $item['status'],
                'merk' => $item['merk'],
                'harga' => $item['harga'],
                'tagline' => $item['tagline'],
                'deskripsi' => $item['deskripsi'],
                'spesifikasi' => $item['spesifikasi'],
                'is_featured' => $item['is_featured'],
            ]);
        }
    }

    /**
     * Membuat ilustrasi vektor produk audio bergaya dark studio photography.
     */
    private function createStudioHardwareSvg(string $path, string $shape): void
    {
        $shapeMarkup = match ($shape) {
            'headphones' => '
                <ellipse cx="400" cy="495" rx="150" ry="22" fill="rgba(139,92,246,0.18)"/>
                <path d="M255 315 C255 170 545 170 545 315" fill="none" stroke="url(#metal)" stroke-width="26" stroke-linecap="round"/>
                <path d="M262 315 C262 182 538 182 538 315" fill="none" stroke="#8B5CF6" stroke-opacity="0.35" stroke-width="2"/>
                <rect x="218" y="295" width="66" height="145" rx="33" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <rect x="516" y="295" width="66" height="145" rx="33" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <circle cx="248" cy="368" r="24" fill="#0B0B0C" stroke="#8B5CF6" stroke-width="2"/>
                <circle cx="552" cy="368" r="24" fill="#0B0B0C" stroke="#8B5CF6" stroke-width="2"/>
                <rect x="275" y="315" width="16" height="105" rx="8" fill="#18181B"/>
                <rect x="509" y="315" width="16" height="105" rx="8" fill="#18181B"/>
            ',
            'soundbar' => '
                <ellipse cx="400" cy="380" rx="290" ry="24" fill="rgba(139,92,246,0.2)"/>
                <rect x="105" y="255" width="590" height="86" rx="22" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <rect x="125" y="272" width="550" height="52" rx="14" fill="url(#mesh)" stroke="#27272A"/>
                <rect x="310" y="262" width="180" height="3" rx="1.5" fill="#8B5CF6"/>
                <circle cx="168" cy="298" r="14" fill="#0B0B0C" stroke="#3F3F46"/>
                <circle cx="400" cy="298" r="16" fill="#0B0B0C" stroke="#8B5CF6" stroke-opacity="0.6"/>
                <circle cx="632" cy="298" r="14" fill="#0B0B0C" stroke="#3F3F46"/>
            ',
            'monitors' => '
                <ellipse cx="400" cy="495" rx="250" ry="20" fill="rgba(139,92,246,0.16)"/>
                <rect x="165" y="130" width="205" height="335" rx="18" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <rect x="430" y="130" width="205" height="335" rx="18" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <circle cx="267" cy="210" r="32" fill="#0B0B0C" stroke="#3F3F46" stroke-width="2"/>
                <circle cx="267" cy="210" r="13" fill="#8B5CF6" fill-opacity="0.7"/>
                <circle cx="267" cy="345" r="68" fill="#0B0B0C" stroke="#3F3F46" stroke-width="3"/>
                <circle cx="267" cy="345" r="24" fill="#1F1F26" stroke="#8B5CF6" stroke-width="2"/>
                <circle cx="533" cy="210" r="32" fill="#0B0B0C" stroke="#3F3F46" stroke-width="2"/>
                <circle cx="533" cy="210" r="13" fill="#8B5CF6" fill-opacity="0.7"/>
                <circle cx="533" cy="345" r="68" fill="#0B0B0C" stroke="#3F3F46" stroke-width="3"/>
                <circle cx="533" cy="345" r="24" fill="#1F1F26" stroke="#8B5CF6" stroke-width="2"/>
            ',
            'dac' => '
                <ellipse cx="400" cy="435" rx="235" ry="22" fill="rgba(139,92,246,0.18)"/>
                <rect x="165" y="210" width="470" height="190" rx="18" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <rect x="195" y="242" width="175" height="58" rx="8" fill="#09090B" stroke="#27272A"/>
                <text x="282" y="276" text-anchor="middle" fill="#A78BFA" font-family="monospace" font-size="18">384kHz · -18dB</text>
                <circle cx="515" cy="305" r="56" fill="url(#metal)" stroke="#8B5CF6" stroke-width="2.5"/>
                <circle cx="515" cy="305" r="36" fill="#141416"/>
                <line x1="515" y1="274" x2="515" y2="288" stroke="#A78BFA" stroke-width="3" stroke-linecap="round"/>
                <circle cx="235" cy="348" r="14" fill="#09090B" stroke="#52525B" stroke-width="2"/>
                <circle cx="295" cy="348" r="18" fill="#09090B" stroke="#8B5CF6" stroke-width="2"/>
            ',
            'microphone' => '
                <ellipse cx="400" cy="500" rx="135" ry="18" fill="rgba(139,92,246,0.18)"/>
                <rect x="335" y="110" width="130" height="175" rx="65" fill="url(#mesh)" stroke="#52525B" stroke-width="2.5"/>
                <rect x="342" y="280" width="116" height="135" rx="18" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <circle cx="400" cy="338" r="8" fill="#8B5CF6"/>
                <ellipse cx="400" cy="390" rx="108" ry="24" fill="none" stroke="#3F3F46" stroke-width="6"/>
                <rect x="388" y="415" width="24" height="72" rx="8" fill="url(#metal)"/>
                <rect x="320" y="482" width="160" height="14" rx="7" fill="url(#metal)"/>
            ',
            'subwoofer' => '
                <ellipse cx="400" cy="498" rx="190" ry="22" fill="rgba(139,92,246,0.2)"/>
                <rect x="235" y="135" width="330" height="330" rx="36" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <circle cx="400" cy="300" r="108" fill="#09090B" stroke="#27272A" stroke-width="4"/>
                <circle cx="400" cy="300" r="72" fill="#141416" stroke="#8B5CF6" stroke-opacity="0.5" stroke-width="2"/>
                <circle cx="400" cy="300" r="32" fill="#1C1C20" stroke="#8B5CF6" stroke-width="2.5"/>
            ',
            'earbuds' => '
                <ellipse cx="400" cy="450" rx="210" ry="22" fill="rgba(139,92,246,0.18)"/>
                <rect x="295" y="160" width="210" height="230" rx="64" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <rect x="315" y="178" width="170" height="90" rx="45" fill="#0B0B0C" stroke="#27272A"/>
                <circle cx="362" cy="224" r="24" fill="#1F1F26" stroke="#8B5CF6" stroke-width="2"/>
                <circle cx="438" cy="224" r="24" fill="#1F1F26" stroke="#8B5CF6" stroke-width="2"/>
                <rect x="355" y="232" width="12" height="58" rx="6" fill="url(#metal)"/>
                <rect x="433" y="232" width="12" height="58" rx="6" fill="url(#metal)"/>
                <circle cx="400" cy="322" r="4" fill="#8B5CF6"/>
            ',
            default => '
                <ellipse cx="400" cy="430" rx="260" ry="22" fill="rgba(139,92,246,0.18)"/>
                <rect x="135" y="215" width="530" height="175" rx="16" fill="url(#chassis)" stroke="#3A3A44" stroke-width="2"/>
                <circle cx="205" cy="302" r="26" fill="#09090B" stroke="#52525B" stroke-width="2"/>
                <circle cx="285" cy="302" r="26" fill="#09090B" stroke="#52525B" stroke-width="2"/>
                <circle cx="395" cy="272" r="18" fill="url(#metal)" stroke="#8B5CF6" stroke-width="2"/>
                <circle cx="465" cy="272" r="18" fill="url(#metal)" stroke="#8B5CF6" stroke-width="2"/>
                <circle cx="535" cy="272" r="18" fill="url(#metal)" stroke="#8B5CF6" stroke-width="2"/>
                <circle cx="598" cy="302" r="34" fill="url(#metal)" stroke="#8B5CF6" stroke-width="2.5"/>
                <circle cx="430" cy="340" r="12" fill="#09090B" stroke="#3F3F46"/>
                <circle cx="495" cy="340" r="12" fill="#09090B" stroke="#3F3F46"/>
            ',
        };

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600" fill="none">
  <defs>
    <radialGradient id="bgGlow" cx="50%" cy="42%" r="60%">
      <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.22"/>
      <stop offset="55%" stop-color="#141416" stop-opacity="1"/>
      <stop offset="100%" stop-color="#0B0B0C" stop-opacity="1"/>
    </radialGradient>
    <linearGradient id="chassis" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#27272E"/>
      <stop offset="50%" stop-color="#16161A"/>
      <stop offset="100%" stop-color="#0F0F12"/>
    </linearGradient>
    <linearGradient id="metal" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#52525B"/>
      <stop offset="50%" stop-color="#27272A"/>
      <stop offset="100%" stop-color="#18181B"/>
    </linearGradient>
    <pattern id="mesh" width="8" height="8" patternUnits="userSpaceOnUse">
      <rect width="8" height="8" fill="#121215"/>
      <circle cx="4" cy="4" r="1.4" fill="#2A2A32"/>
    </pattern>
  </defs>
  <rect width="800" height="600" fill="url(#bgGlow)"/>
  {$shapeMarkup}
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);
    }
}
