<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Buku: {{ $book->judul }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-6">
                    @csrf @method('PATCH')

                    @if(auth()->user()->hasRole('admin'))
                        <div>
                            <x-input-label for="judul" value="Judul Buku" />
                            <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul', $book->judul)" required />
                        </div>
                        <div>
                            <x-input-label for="penulis" value="Penulis" />
                            <x-text-input id="penulis" name="penulis" type="text" class="mt-1 block w-full" :value="old('penulis', $book->penulis)" required />
                        </div>
                        <div>
                            <x-input-label for="harga" value="Harga" />
                            <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga', $book->harga)" required />
                        </div>
                    @endif

                    <div>
                        <x-input-label for="stock" value="Stok" />
                        <x-text-input id="stock" name="stock" type="number" class="mt-1 block w-full" :value="old('stock', $book->stock)" required />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Perbarui Buku</x-primary-button>
                        <a href="{{ route('books.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>