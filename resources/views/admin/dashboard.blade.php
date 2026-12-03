@extends('layouts.admin.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-5 rounded shadow border-l-4 border-indigo-600">
        <p class="text-xs text-gray-500">Total Koleksi Busana</p>
        <p class="text-2xl font-bold">{{ $totalProduk }}</p>
    </div>
    <div class="bg-white p-5 rounded shadow border-l-4 border-green-600">
        <p class="text-xs text-gray-500">Total Pelanggan Terdaftar</p>
        <p class="text-2xl font-bold">{{ $totalPelanggan }}</p>
    </div>
    <div class="bg-white p-5 rounded shadow border-l-4 border-red-600">
        <p class="text-xs text-gray-500">Pesanan Belum Dibayar (COD)</p>
        <p class="text-2xl font-bold">{{ $belumBayar }}</p>
    </div>
</div>

<div class="bg-white p-6 rounded shadow">
    <h3 class="text-lg font-bold mb-4">Daftar Transaksi & Status Pembayaran Pelanggan</h3>
    <table class="w-full text-left border-collapse text-sm">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="p-3">Pelanggan</th>
                <th class="p-3">Alamat</th>
                <th class="p-3">Total</th>
                <th class="p-3">Metode</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr class="border-b">
                <td class="p-3 font-medium">{{ $order->user->name }}</td>
                <td class="p-3">{{ $order->alamat_pengiriman }}</td>
                <td class="p-3">Rp {{ number_format($order->total_harga) }}</td>
                <td class="p-3">{{ $order->metode_pembayaran }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs rounded {{ $order->status_pembayaran == 'Sudah Dibayar' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $order->status_pembayaran }}
                    </span>
                </td>
                <td class="p-3">
                    @if($order->status_pembayaran == 'Belum Dibayar')
                    <form action="{{ route('admin.order.lunas', $order->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs">Tandai Sudah Bayar</button>
                    </form>
                    @else
                    <span class="text-xs text-gray-400">Lunas</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection