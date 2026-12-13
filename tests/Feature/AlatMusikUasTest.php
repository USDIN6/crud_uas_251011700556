<?php

namespace Tests\Feature;

use App\Models\AlatMusik;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\AlatMusikSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlatMusikUasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed([AdminSeeder::class, AlatMusikSeeder::class]);
    }

    public function test_halaman_publik_dapat_diakses_tanpa_login_dan_menampilkan_data(): void
    {
        $overview = $this->get('/');
        $overview->assertStatus(200);
        $overview->assertSee('Auralis One ANC');
        $overview->assertDontSee(route('login'), false);

        $productsPage = $this->get(route('public.products'));
        $productsPage->assertStatus(200);
        $productsPage->assertSee('Auralis Audio Lineup');
        $productsPage->assertDontSee(route('login'), false);

        $searchResponse = $this->get('/products?q=CinemaBar');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Auralis CinemaBar Atmos');

        $alat = AlatMusik::first();
        $this->get(route('public.show', $alat->id))->assertStatus(200)->assertSee($alat->nama_alat);
        $this->get(route('public.detail', $alat->id))->assertStatus(200)->assertSee($alat->nama_alat);

        // AJAX partial pagination & category filter (no full-page reload)
        $page2 = $this->get('/products?page=2', ['X-Requested-With' => 'XMLHttpRequest']);
        $page2->assertStatus(200);
        $page2->assertDontSee('<!DOCTYPE html>', false);
        $page2->assertSee('Auralis Spatial Sphere');

        $catFilter = $this->get('/products?jenis=Headphones', ['X-Requested-With' => 'XMLHttpRequest']);
        $catFilter->assertStatus(200);
        $catFilter->assertDontSee('<!DOCTYPE html>', false);
        $catFilter->assertSee('Auralis One ANC');
    }

    public function test_checkout_audio_bag_membuat_pesanan_dan_dapat_dilacak_di_halaman_track(): void
    {
        $alat = AlatMusik::firstOrFail();

        $response = $this->postJson(route('orders.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jl. Sudirman No. 10, Jakarta',
            'notes' => 'Mohon uji akustik sebelum kirim',
            'items' => [
                ['id' => $alat->id, 'qty' => 2],
            ],
        ]);

        $response->assertStatus(201)->assertJson(['success' => true]);

        $order = Order::firstOrFail();
        $this->assertSame('Budi Santoso', $order->customer_name);
        $this->assertSame($alat->harga * 2, $order->total_amount);
        $this->assertSame('Pending', $order->status);

        // Halaman Lacak Pesanan publik
        $trackEmpty = $this->get(route('orders.track'));
        $trackEmpty->assertStatus(200)->assertSee('Lacak Pesanan Anda')->assertDontSee(route('login'), false);

        $trackFound = $this->get(route('orders.track', ['code' => $order->order_code]));
        $trackFound->assertStatus(200)->assertSee($order->order_code)->assertSee('Budi Santoso');

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.orders.index'))
            ->assertStatus(200)
            ->assertSee($order->order_code);

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'status' => 'Confirmed',
        ])->assertRedirect(route('admin.orders.index'));

        $this->assertSame('Confirmed', $order->fresh()->status);
    }

    public function test_halaman_admin_terproteksi_saat_belum_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/alat-musik')->assertRedirect('/login');
        $this->get('/admin/alat-musik/create')->assertRedirect('/login');
        $this->get('/admin/alat-musik/export-pdf')->assertRedirect('/login');
        $this->get('/admin/orders')->assertRedirect('/login');
    }

    public function test_login_gagal_jika_username_atau_password_salah(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'salah123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_berhasil_dan_logout_kembali_terproteksi(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/alat-musik');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/admin/alat-musik')->assertRedirect('/login');
    }

    public function test_validasi_form_kosong_dan_file_tidak_valid_saat_create(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $emptyResponse = $this->actingAs($admin)
            ->from('/admin/alat-musik/create')
            ->post('/admin/alat-musik', []);

        $emptyResponse->assertRedirect('/admin/alat-musik/create');
        $emptyResponse->assertSessionHasErrors(['gambar', 'nama_alat', 'jenis', 'kondisi', 'status', 'merk', 'harga']);

        $nonImage = UploadedFile::fake()->create('dokumen.pdf', 200, 'application/pdf');
        $invalidFileResponse = $this->actingAs($admin)
            ->from('/admin/alat-musik/create')
            ->post('/admin/alat-musik', [
                'gambar' => $nonImage,
                'nama_alat' => 'Auralis Test Monitor',
                'jenis' => 'Studio Monitor',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 4500000,
            ]);

        $invalidFileResponse->assertSessionHasErrors('gambar');

        $oversized = UploadedFile::fake()->image('besar.jpg')->size(2500);
        $oversizedResponse = $this->actingAs($admin)
            ->from('/admin/alat-musik/create')
            ->post('/admin/alat-musik', [
                'gambar' => $oversized,
                'nama_alat' => 'Auralis Test Monitor',
                'jenis' => 'Studio Monitor',
                'kondisi' => 'Baik',
                'status' => 'Tersedia',
                'merk' => 'Auralis',
                'harga' => 4500000,
            ]);

        $oversizedResponse->assertSessionHasErrors('gambar');
    }

    public function test_crud_lengkap_dan_penggantian_gambar_berjalan(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        // Create
        $file1 = UploadedFile::fake()->image('headphone1.png', 400, 300);
        $createResponse = $this->actingAs($admin)->post('/admin/alat-musik', [
            'gambar' => $file1,
            'nama_alat' => 'Auralis Planar X',
            'jenis' => 'Headphones',
            'kondisi' => 'Baik',
            'status' => 'Tersedia',
            'merk' => 'Auralis',
            'harga' => 8500000,
            'tagline' => 'Reference open-back planar.',
            'is_featured' => '1',
        ]);

        $createResponse->assertRedirect('/admin/alat-musik');
        $createResponse->assertSessionHas('success');

        $created = AlatMusik::where('nama_alat', 'Auralis Planar X')->firstOrFail();
        $oldPath = $created->gambar;
        Storage::disk('public')->assertExists($oldPath);

        // Read
        $this->actingAs($admin)->get('/admin/alat-musik')->assertStatus(200)->assertSee('Auralis Planar X');
        $this->actingAs($admin)->get(route('admin.alat-musik.show', $created))->assertStatus(200)->assertSee('8.500.000');

        // Update tanpa ganti gambar
        $this->actingAs($admin)->put(route('admin.alat-musik.update', $created), [
            'nama_alat' => 'Auralis Planar X2',
            'jenis' => 'Headphones',
            'kondisi' => 'Rusak Ringan',
            'status' => 'Perbaikan',
            'merk' => 'Auralis',
            'harga' => 7900000,
        ])->assertRedirect('/admin/alat-musik');

        $created->refresh();
        $this->assertSame('Auralis Planar X2', $created->nama_alat);
        $this->assertSame(7900000, $created->harga);
        $this->assertSame($oldPath, $created->gambar);
        Storage::disk('public')->assertExists($oldPath);

        // Update dengan gambar baru -> gambar lama terhapus
        $file2 = UploadedFile::fake()->image('headphone2.png', 400, 300);
        $this->actingAs($admin)->put(route('admin.alat-musik.update', $created), [
            'gambar' => $file2,
            'nama_alat' => 'Auralis Planar X2',
            'jenis' => 'Headphones',
            'kondisi' => 'Baik',
            'status' => 'Tersedia',
            'merk' => 'Auralis',
            'harga' => 8900000,
        ])->assertRedirect('/admin/alat-musik');

        $created->refresh();
        $newPath = $created->gambar;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        // Delete -> record dan gambar terhapus
        $this->actingAs($admin)->delete(route('admin.alat-musik.destroy', $created))
            ->assertRedirect('/admin/alat-musik');

        $this->assertDatabaseMissing('alat_musiks', ['id' => $created->id]);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_export_pdf_berhasil_mengunduh_file_pdf(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.alat-musik.pdf'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}
