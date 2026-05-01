<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Penjualan (Staff Only)') }}
            </h2>
            <div class="flex gap-2">
                {{-- Tombol Kembali ke Stok Buku (Hanya Staff yang bisa akses route ini) --}}
                <a href="{{ route('books.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                    Lihat Stok Buku
                </a>
                {{-- Tombol untuk melakukan pembelian baru --}}
                <a href="{{ route('sales.create') }}" class="bg-blue-500 hover:bg-blue-700 text-black font-bold py-2 px-4 rounded text-sm transition shadow-sm">
                    + Tambah Pembelian
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Alert Notifikasi --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            {{-- Header Tabel dengan kontras gelap agar teks putih jelas --}}
                            <thead class="text-xs text-white uppercase bg-gray-800">
                                <tr>
                                    <th class="px-6 py-4 font-bold">Waktu Transaksi</th>
                                    <th class="px-6 py-4 font-bold">Judul Buku</th>
                                    <th class="px-6 py-4 font-bold text-center">Jumlah</th>
                                    <th class="px-6 py-4 font-bold">Total Harga</th>
                                    <th class="px-6 py-4 font-bold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($sales as $sale)
                                    <tr class="hover:bg-gray-50 transition border-b">
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                            {{ $sale->created_at->format('d M Y') }}
                                            <span class="text-xs text-gray-400 block">{{ $sale->created_at->format('H:i') }} WIB</span>
                                        </td>
                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $sale->book->judul ?? 'Buku Telah Dihapus' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                                -{{ $sale->jumlah }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-green-600">
                                            Rp {{ number_format($sale->total_harga, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded font-bold uppercase">Berhasil</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic bg-gray-50">
                                            Belum ada data transaksi yang tercatat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Navigasi Halaman (Pagination) --}}
                    <div class="mt-6">
                        {{ $sales->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>