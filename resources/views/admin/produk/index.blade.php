@extends('layouts.admin.app')
@section('title', 'Kelola Busana')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Daftar Koleksi Busana</h3>
            <a href="{{ route('admin.produk.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded text-xs font-semibold hover:bg-indigo-700 transition">
                + Tambah Busana
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="p-3 border">Foto</th>
                        <th class="p-3 border">Nama Baju / Hijab</th>
                        <th class="p-3 border">Kategori</th>
                        <th class="p-3 border">Harga</th>
                        <th class="p-3 border">Stok</th>
                        <th class="p-3 border">Hot Item</th>
                        <th class="p-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $item)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 border">
                                <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar)) : 'https://via.placeholder.com/60x80?text=Busana' }}"
                                    class="w-12 h-16 object-cover rounded">
                            </td>
                            <td class="p-3 border font-semibold text-gray-900">{{ $item->nama_baju }}</td>
                            <td class="p-3 border">
                                <span
                                    class="text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded font-medium">{{ $item->kategori }}</span>
                            </td>
                            <td class="p-3 border">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="p-3 border">{{ $item->stok }}</td>
                            <td class="p-3 border">{{ $item->is_hot ? '🔥 Ya' : 'Tidak' }}</td>
                            <td class="p-3 border text-center space-x-1">
                                <a href="{{ route('admin.produk.edit', $item->id) }}"
                                    class="inline-block bg-yellow-500 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-yellow-600">Edit</a>

                                <button type="button"
                                    onclick="openDeleteModal('{{ route('admin.produk.destroy', $item->id) }}', '{{ addslashes($item->nama_baju) }}')"
                                    class="bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-4 text-center text-gray-500">Belum ada data busana.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <!-- Pembungkus luar (Overlay layar penuh) menggunakan CSS Grid -->
    <div id="deleteModal" class="fixed inset-0 hidden bg-black/50 backdrop-blur-xs"
        style="z-index: 9999; place-items: center;">

        <!-- Kotak putih modal (tambahkan margin-left jika ingin menggeser dari sidebar) -->
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 overflow-hidden">
            <div class="flex justify-between items-center px-5 py-4 border-b">
                <h5 class="text-base font-bold text-gray-800">Konfirmasi Hapus</h5>
                <button type="button" onclick="closeDeleteModal()"
                    class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
            </div>
            <div class="p-5 text-sm text-gray-600">
                Apakah kamu yakin ingin menghapus <strong id="deleteItemName" class="text-gray-900"></strong>?
            </div>
            <div class="flex justify-end gap-2 px-5 py-3 bg-gray-50 border-t">
                <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-200 rounded hover:bg-gray-300 transition">
                    Batal
                </button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-red-600 rounded hover:bg-red-700 transition">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        const deleteModal = document.getElementById('deleteModal');

        function openDeleteModal(url, name) {
            document.getElementById('deleteForm').action = url;
            document.getElementById('deleteItemName').textContent = name;
            deleteModal.classList.remove('hidden');
            deleteModal.style.display = 'grid'; // Mengaktifkan place-items: center
        }

        function closeDeleteModal() {
            deleteModal.style.display = 'none';
            deleteModal.classList.add('hidden');
        }

        deleteModal.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });
    </script>
@endsection
