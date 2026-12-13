<?php

namespace App\Http\Controllers;

use App\Models\AlatMusik;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman lacak status pesanan berdasarkan kode order.
     */
    public function track(Request $request): View
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $searched = $code !== '';
        $order = $searched ? Order::where('order_code', $code)->first() : null;

        return view('public.track', compact('order', 'code', 'searched'));
    }

    /**
     * Menampilkan daftar pesanan pelanggan di panel admin.
     */
    public function index(): View
    {
        $orders = Order::orderByDesc('id')->get();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menerima checkout / permintaan penawaran dari pengunjung storefront publik.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer', 'exists:alat_musiks,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_email.required' => 'Email wajib diisi.',
            'customer_email.email' => 'Format email tidak valid.',
            'customer_phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'items.required' => 'Tas belanja masih kosong.',
            'items.min' => 'Pilih minimal 1 produk audio.',
        ]);

        // Hitung ulang harga & subtotal di server agar aman dari manipulasi client
        $normalizedItems = [];
        $totalAmount = 0;

        foreach ($validated['items'] as $entry) {
            $product = AlatMusik::findOrFail($entry['id']);
            $qty = (int) $entry['qty'];
            $subtotal = $product->harga * $qty;
            $totalAmount += $subtotal;

            $normalizedItems[] = [
                'id' => $product->id,
                'nama_alat' => $product->nama_alat,
                'merk' => $product->merk,
                'harga' => $product->harga,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        $order = Order::create([
            'order_code' => 'AUR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'notes' => $validated['notes'] ?? null,
            'items' => $normalizedItems,
            'total_amount' => $totalAmount,
            'status' => 'Pending',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'order_code' => $order->order_code,
                'total_formatted' => $order->formattedTotal(),
                'message' => 'Pesanan Anda berhasil dikirim dengan kode ' . $order->order_code . '.',
            ], 201);
        }

        return back()->with('success', 'Pesanan ' . $order->order_code . ' berhasil dikirim.');
    }

    /**
     * Memperbarui status pesanan oleh admin.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUS_OPTIONS)],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Status pesanan {$order->order_code} diperbarui menjadi {$order->status}.");
    }

    /**
     * Menghapus data pesanan di panel admin.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $code = $order->order_code;
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Pesanan {$code} berhasil dihapus.");
    }
}
