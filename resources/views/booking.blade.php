@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#050505] text-white py-20 px-6">
    <div class="max-w-2xl mx-auto">
        
        <div class="flex items-center space-x-2 text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-8">
            <a href="{{ url('/dashboard?username='.$username) }}" class="hover:text-[#f3c193]">Dashboard</a>
            <span>/</span>
            <span class="text-[#f3c193]">Booking Confirmation</span>
        </div>

        <div class="bg-[#111111] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl relative">
            <div class="h-1.5 w-full bg-[#f3c193]"></div>

            <div class="p-10 space-y-10">
                <div class="text-center space-y-2">
                    <h2 class="text-3xl font-serif italic tracking-wide">Reservation Note</h2>
                    <p class="text-[10px] text-gray-500 uppercase tracking-[0.3em]">CUKIL Lounge & Workshop</p>
                </div>

                <div class="space-y-6 border-t border-b border-gray-800/50 py-8">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 uppercase tracking-widest">CUSTOMER</span>
                        <span class="text-sm font-medium text-gray-200">{{ $username }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 uppercase tracking-widest">Tipe Jasa</span>
                        <span class="text-sm font-serif italic text-[#f3c193]">{{ $jasa }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 uppercase tracking-widest">Date & Time</span>
                        <span class="text-sm text-gray-200">{{ date('d M Y') }} • {{ date('H:i') }} WIB</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 uppercase tracking-widest">Status</span>
                        <span class="text-[10px] font-bold text-yellow-600 bg-yellow-600/10 px-2 py-0.5 rounded">PENDING PAYMENT</span>
                    </div>
                </div>

                <div class="flex justify-between items-center px-4 py-6 bg-[#0a0a0a] rounded-lg border border-gray-800">
                    <span class="text-xs text-gray-400 uppercase tracking-widest">TOTAL PEMBAYARAN</span>
                    <span class="text-2xl font-serif text-[#f3c193]">
                        Rp {{ number_format($harga, 0, ',', '.') }} </span>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start space-x-4 p-4 bg-blue-900/10 border border-blue-900/30 rounded-lg">
                        <svg class="w-5 h-5 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-[11px] text-gray-400 leading-relaxed">
                            Silakan tunjukkan halaman ini kepada petugas kami saat tiba di workshop. 
                            Pembayaran dilakukan di kasir setelah pengerjaan selesai.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col space-y-3 pt-4">
                    <button onclick="window.print()" class="w-full bg-white text-black font-bold py-4 rounded text-[10px] uppercase tracking-widest hover:bg-gray-200 transition">
                        Download / Print Receipt
                    </button>
                    <a href="{{ url('/pengelolaan?username='.$username) }}" class="text-center text-[10px] text-gray-500 hover:text-[#f3c193] uppercase tracking-widest py-2 transition">
                        Lihat Antrean Saat Ini
                    </a>
                </div>
            </div>

            <div class="flex justify-center pb-6 opacity-20">
                <div class="flex space-x-1">
                    @for($i = 0; $i < 20; $i++)
                        <div class="w-1 h-1 bg-gray-600 rounded-full"></div>
                    @endfor
                </div>
            </div>
        </div>

        <p class="text-center mt-10 text-[9px] text-gray-600 uppercase tracking-[0.5em]">
            Thank you for choosing CUKIL
        </p>
    </div>
</div>
@endsection