<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Buku Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('books.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <x-input-label for="judul" value="Judul Buku" />
                        <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul')" required />
                    </div>
                    <div>
                        <x-input-label for="penulis" value="Penulis" />
                        <x-text-input id="penulis" name="penulis" type="text" class="mt-1 block w-full" :value="old('penulis')" required />
                    </div>
                    <div>
                        <x-input-label for="stock" value="Stok" />
                        <x-text-input id="stock" name="stock" type="number" class="mt-1 block w-full" :value="old('stock')" required />
                    </div>
                    <div>
                        <x-input-label for="harga" value="Harga" />
                        <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga')" required />
                    </div>
                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan Buku</x-primary-button>
                        <a href="{{ route('books.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>