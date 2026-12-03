@extends('layouts.pelanggan.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-4xl mx-auto px-10 py-12">
    <h1 class="text-2xl font-bold mb-6">🛒 Keranjang Belanja</h1>

    @if($carts->count() > 0)
    <div class="bg-white border rounded-lg p-6 shadow-sm mb-8">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b">
                    <th class="pb-3">Busana</th>
                    <th class="pb-3">Harga</th>
                    <th class="pb-3">Jumlah</th>
                    <th class="pb-3">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($carts as $c)
                @php $sub = $c->product->harga * $c->qty; $total += $sub; @endphp
                <tr class="border-b">
                    <td class="py-3 font-medium">{{ $c->product->nama_baju }}</td>
                    <td class="py-3">Rp {{ number_format($c->product->harga) }}</td>
                    <td class="py-3">{{ $c->qty }}</td>
                    <td class="py-3 font-semibold">Rp {{ number_format($sub) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-right mt-4 text-lg font-bold">
            Total Pembayaran: <span class="text-indigo-600">Rp {{ number_format($total) }}</span>
        </div>
    </div>

    <div class="bg-gray-50 border rounded-lg p-6">
        <h2 class="text-lg font-bold mb-4">Informasi Pengiriman & Pembayaran</h2>
        <form action="{{ route('pelanggan.checkout') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Alamat Pengiriman Lengkap</label>
                <textarea name="alamat_pengiriman" required rows="3" class="w-full border rounded p-2 mt-1">{{ Auth::user()->alamat }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="w-full border rounded p-2 mt-1">
                    <option value="COD">COD (Bayar di Tempat saat Barang Sampai)</option>
                    <option value="Transfer">Transfer Bank (Otomatis Lunas)</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded font-bold hover:bg-indigo-700">
                Buat Pesanan Sekarang
            </button>
        </form>
    </div>
    @else
    <div class="text-center py-12 border rounded-lg">
        <p class="text-gray-500 mb-4">Keranjang belanja masih kosong.</p>
        <a href="{{ route('pelanggan.index') }}" class="bg-indigo-600 text-white px-5 py-2 rounded text-sm">Mulai Belanja</a>
    </div>
    @endif
</div>
@endsection