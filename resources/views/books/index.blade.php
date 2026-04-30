<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Buku</h2>
            @if(auth()->user()->can('create books') || auth()->user()->hasRole('admin'))
            <a href="{{ route('books.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Tambah Buku
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">No</th>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Penulis</th>
                                <th class="px-6 py-3">Stok</th>
                                <th class="px-6 py-3">Harga</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $key => $book)
                            <tr class="bg-white border-b">
                                <td class="px-6 py-4">{{ method_exists($books, 'firstItem') ? $books->firstItem() + $key : $key + 1 }}</td>
                                <td class="px-6 py-4 font-medium">{{ $book->judul }}</td>
                                <td class="px-6 py-4">{{ $book->penulis }}</td>
                                <td class="px-6 py-4">{{ $book->stock }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($book->harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    {{-- Tombol Edit (Akses admin huruf kecil) --}}
                                    @if(auth()->user()->can('edit books') || auth()->user()->hasRole('admin'))
                                        <a href="{{ route('books.edit', $book) }}" class="text-blue-600 hover:underline">Edit</a>
                                    @endif

                                    {{-- Tombol Hapus (Akses admin huruf kecil) --}}
                                    @if(auth()->user()->can('delete books') || auth()->user()->hasRole('admin'))
                                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $books->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>