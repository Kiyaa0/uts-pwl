<x-app-layout>
    <x-slot name="header">
        {{-- Judul diubah menjadi Pembelian Buku --}}
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembelian Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('sales.store') }}" class="space-y-6">
                    @csrf

                    {{-- Pilih Buku --}}
                    <div>
                        <x-input-label for="book_id" value="Pilih Buku" />
                        <select name="book_id" id="book_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 @error('book_id') border-red-500 @enderror" required>
                            <option value="">-- Pilih Buku yang Ingin Dibeli --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->judul }} (Stok: {{ $book->stock }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('book_id')" class="mt-2" />
                    </div>

                    {{-- Berapa buku yg mau di beli --}}
                    <div>
                        {{-- Label diubah sesuai permintaan Anda --}}
                        <x-input-label for="jumlah" value="Berapa buku yang mau dibeli?" />
                        <x-text-input id="jumlah" name="jumlah" type="number" 
                            class="mt-1 block w-full @error('jumlah') border-red-500 @enderror" 
                            value="{{ old('jumlah') }}" 
                            placeholder="Contoh: 1"
                            required />
                        
                        <x-input-error :messages="$errors->get('jumlah')" class="mt-2 font-bold" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>
                            {{ __('Konfirmasi Pembelian') }}
                        </x-primary-button>

                        {{-- Navigasi Batal --}}
                        @if(auth()->user()->role === 'staff')
                            <a href="{{ route('sales.index') }}" class="text-sm text-gray-600 hover:underline">
                                Kembali ke Riwayat
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:underline">
                                Batal
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>