<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalProduk    = Product::count();
        $totalOrder     = Order::count();
        $belumBayar     = Order::where('status_pembayaran', 'Belum Dibayar')->count();
        $sudahBayar     = Order::where('status_pembayaran', 'Sudah Dibayar')->count();
        $pendapatan     = Order::where('status_pembayaran', 'Sudah Dibayar')->sum('total_harga');
        $orders         = Order::with('user')->latest()->get();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalProduk',
            'totalOrder',
            'belumBayar',
            'sudahBayar',
            'pendapatan',
            'orders'
        ));
    }

    // --- KELOLA PELANGGAN ---
    public function pelanggan()
    {
        $pelanggans = User::where('role', 'pelanggan')->latest()->get();
        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function hapusPelanggan($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Data pelanggan berhasil dihapus.');
    }

    // --- KELOLA PRODUK BUSANA ---
    public function produk()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.produk.index', compact('products'));
    }

    public function createProduk()
    {
        return view('admin.produk.create');
    }

    public function storeProduk(Request $request)
    {
        $request->validate([
            'nama_baju' => 'required|string|max:255',
            'kategori'  => 'required|string',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('produk', 'public');
        }

        Product::create([
            'nama_baju' => $request->nama_baju,
            'kategori'  => $request->kategori,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
            'gambar'    => $path,
            'is_hot'    => $request->has('is_hot'),
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Busana berhasil ditambahkan.');
    }

    public function editProduk($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.produk.edit', compact('product'));
    }

    public function updateProduk(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'nama_baju' => 'required|string|max:255',
            'kategori'  => 'required|string',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = $product->gambar;
        if ($request->hasFile('gambar')) {
            if ($product->gambar && ! str_starts_with($product->gambar, 'http')) {
                Storage::disk('public')->delete($product->gambar);
            }
            $path = $request->file('gambar')->store('produk', 'public');
        }

        $product->update([
            'nama_baju' => $request->nama_baju,
            'kategori'  => $request->kategori,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
            'gambar'    => $path,
            'is_hot'    => $request->has('is_hot'),
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Data busana berhasil diperbarui.');
    }

    public function destroyProduk($id)
    {
        $product = Product::findOrFail($id);

        // Hapus file gambar dari storage jika ada dan bukan link URL eksternal (http/https)
        if ($product->gambar && ! str_starts_with($product->gambar, 'http')) {
            if (Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
        }

        $product->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Busana berhasil dihapus.');
    }

    // --- KONFIRMASI PEMBAYARAN ---
    public function konfirmasiOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status_pembayaran' => 'Sudah Dibayar']);

        return back()->with('success', 'Status pembayaran berhasil dikonfirmasi.');
    }
}
