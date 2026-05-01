<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Ringkasan Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Grid Container untuk Card Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                
                <!-- Card 1: Total Stok -->
                <div class="bg-white overflow-hidden shadow-md rounded-lg border-b-4 border-blue-500">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500 uppercase font-bold">Total Stok Buku</p>
                                <p class="text-3xl font-black text-gray-800">{{ $totalStok }}</p>
                            </div>
                            <div class="text-blue-500 bg-blue-100 p-3 rounded-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Buku Terjual -->
                <div class="bg-white overflow-hidden shadow-md rounded-lg border-b-4 border-red-500">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500 uppercase font-bold">Buku Terjual</p>
                                <p class="text-3xl font-black text-gray-800">{{ $totalTerjual }}</p>
                            </div>
                            <div class="text-red-500 bg-red-100 p-3 rounded-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Pendapatan -->
                <div class="bg-white overflow-hidden shadow-md rounded-lg border-b-4 border-green-500">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500 uppercase font-bold">Total Pendapatan</p>
                                <p class="text-3xl font-black text-green-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-green-500 bg-green-100 p-3 rounded-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Pesan Sambutan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-bold text-lg">
                    Selamat Datang kembali, {{ Auth::user()->name }}! 👋
                    <p class="text-sm font-normal text-gray-500 mt-1">Sistem mendeteksi Anda login sebagai <strong>{{ strtoupper(Auth::user()->role) }}</strong>.</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>