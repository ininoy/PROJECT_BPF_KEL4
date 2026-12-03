@extends('layouts.admin.app')
@section('title', 'Kelola Data Pelanggan')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-gray-800">Daftar Data Pelanggan</h3>
        <span class="text-xs bg-indigo-100 text-indigo-700 font-semibold px-3 py-1 rounded-full">
            Total: {{ $pelanggans->count() }} Pelanggan
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="p-3 border">No</th>
                    <th class="p-3 border">Nama Lengkap</th>
                    <th class="p-3 border">Email</th>
                    <th class="p-3 border">Alamat</th>
                    <th class="p-3 border">Terdaftar Sejak</th>
                    <th class="p-3 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $index => $p)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 border">{{ $index + 1 }}</td>
                    <td class="p-3 border font-semibold text-gray-900">{{ $p->name }}</td>
                    <td class="p-3 border text-gray-600">{{ $p->email }}</td>
                    <td class="p-3 border text-gray-600">{{ $p->alamat ?? '-' }}</td>
                    <td class="p-3 border text-gray-500">{{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}</td>
                    <td class="p-3 border text-center">
                        <form action="{{ route('admin.pelanggan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-red-700 transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">Belum ada data pelanggan yang terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection