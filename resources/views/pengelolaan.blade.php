@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#050505] text-white py-12 px-6">
    <div class="max-w-6xl mx-auto space-y-10">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-2">
                <h2 class="text-4xl font-serif font-medium">Daftar Antrean Booking</h2>
                <p class="text-gray-500 text-sm">Memantau status pencucian kendaraan secara real-time.</p>
            </div>
            
            <div class="bg-[#1a1a1a] border border-gray-800 p-4 flex items-center space-x-6 rounded">
                <span class="text-xs uppercase tracking-[0.2em] text-gray-400">Total Antrian:</span>
                <span class="text-2xl font-serif text-[#f3c193] bg-[#0a0a0a] px-4 py-1 border border-gray-700">
                    {{ count($antrian) }}
                </span>
            </div>
        </div>

        <div class="bg-[#111111] border border-gray-800 rounded-lg overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#1a1a1a] border-b border-gray-800">
                            <th class="px-6 py-5 text-[10px] font-bold text-gray-500 uppercase tracking-widest">No</th>
                            <th class="px-6 py-5 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Pelanggan</th>
                            <th class="px-6 py-5 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Kendaraan</th>
                            <th class="px-6 py-5 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Tipe</th>
                            <th class="px-6 py-5 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-5 text-[10px] font-bold text-gray-500 uppercase tracking-widest text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @foreach($antrian as $item)
                        <tr class="hover:bg-[#161616] transition-colors duration-300">
                            <td class="px-6 py-6 text-sm font-medium text-[#f3c193]">{{ $item['no_antrian'] }}</td>
                            
                            <td class="px-6 py-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center text-[10px] font-bold text-gray-400 uppercase">
                                        {{ substr($item['nama'], 0, 2) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-200">{{ $item['nama'] }}</span>
                                </div>
                            </td>
                            
                            <td class="px-6 py-6 text-sm text-gray-400">{{ $item['kendaraan'] }}</td>
                            
                            <td class="px-6 py-6">
                                <span class="inline-flex items-center space-x-2 px-3 py-1 bg-[#1a1a1a] border border-gray-800 rounded text-[10px] text-gray-400 uppercase tracking-tighter">
                                    @if($item['tipe'] == 'Motor')
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M21 15c0-1.1-.9-2-2-2h-3l-2-2H8l-2 2H3c-1.1 0-2 .9-2 2v2c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2v-2z"/></svg>
                                    @else
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                                    @endif
                                    <span>{{ $item['tipe'] }}</span>
                                </span>
                            </td>
                            
                            <td class="px-6 py-6">
                                @if($item['status'] == 'Selesai')
                                    <span class="inline-flex items-center px-3 py-1 bg-green-900/10 border border-green-900/30 text-green-500 text-[10px] font-bold rounded-full">
                                        <span class="w-1 h-1 bg-green-500 rounded-full mr-2"></span> Selesai
                                    </span>
                                @elseif($item['status'] == 'Proses')
                                    <span class="inline-flex items-center px-3 py-1 bg-blue-900/10 border border-blue-900/30 text-blue-400 text-[10px] font-bold rounded-full">
                                        <span class="w-1 h-1 bg-blue-400 rounded-full mr-2 animate-pulse"></span> Sedang Dicuci
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 bg-yellow-900/10 border border-yellow-900/30 text-[#f3c193] text-[10px] font-bold rounded-full">
                                        <span class="w-1 h-1 bg-[#f3c193] rounded-full mr-2"></span> Menunggu
                                    </span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-6 text-sm text-gray-300 text-right">
                                Rp {{ number_format($item['harga'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-[#111111] border border-gray-800 p-5 rounded flex items-center justify-center space-x-4">
            <svg class="w-5 h-5 text-[#f3c193]" fill="currentColor" viewBox="0 0 20 20">
                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
            </svg>
            <span class="text-[10px] font-bold tracking-[0.2em] text-[#f3c193] uppercase">Metode Pembayaran Tersedia: Tunai (Cash) di Kasir</span>
        </div>

    </div>
</div>
@endsection