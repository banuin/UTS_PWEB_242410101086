@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#050505] text-white py-16 px-6">
    <div class="max-w-6xl mx-auto space-y-12">
        
        <div class="text-center space-y-4">
            <h2 class="text-4xl font-serif italic tracking-wide">Silahkan Pilih Layanan Anda</h2>
            <p class="text-gray-500 text-sm max-w-lg mx-auto">Pilih layanan premium yang sesuai dengan kebutuhan kendaraan Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="group bg-[#111111] border border-gray-800 p-8 rounded-2xl hover:border-[#f3c193] transition duration-500 flex flex-col justify-between">
                <div>
                    <div class="text-[#f3c193] mb-6">
                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M21 15c0-1.1-.9-2-2-2h-3l-2-2H8l-2 2H3c-1.1 0-2 .9-2 2v2c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2v-2z"/></svg>
                    </div>
                    <h3 class="text-2xl font-serif mb-3">Cuci Motor Kilat</h3>
                    <p class="text-gray-500 text-xs leading-relaxed mb-6">Pembersihan cepat namun menyeluruh untuk mobilitas harian Anda yang padat.</p>
                    <p class="text-2xl font-serif text-[#f3c193] mb-8">Rp 15.000</p>
                </div>
                <a href="{{ url('/booking?username='.$username.'&jasa=Cuci Motor Kilat&harga=15000') }}" 
                    class="block text-center bg-transparent border border-[#f3c193] text-[#f3c193] hover:bg-[#f3c193] hover:text-black font-bold py-3 rounded-lg text-[10px] uppercase tracking-widest transition duration-300">
                    BOOK THIS SERVICE
                </a>    
            </div>

            <div class="group bg-[#111111] border border-gray-800 p-8 rounded-2xl hover:border-[#f3c193] transition duration-500 flex flex-col justify-between shadow-[0_0_30px_rgba(243,193,147,0.05)]">
                <div>
                    <div class="text-[#f3c193] mb-6">
                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                    </div>
                    <h3 class="text-2xl font-serif mb-3">Mobil Polishing</h3>
                    <p class="text-gray-500 text-xs leading-relaxed mb-6">Layanan cuci medium dengan tambahan wax manual untuk kilau yang lebih tahan lama.</p>
                    <p class="text-2xl font-serif text-[#f3c193] mb-8">Rp 50.000</p>
                </div>
                <a href="{{ url('/booking?username='.$username.'&jasa=Mobil Polishing&harga=50000') }}" 
                    class="block text-center bg-transparent border border-[#f3c193] text-[#f3c193] hover:bg-[#f3c193] hover:text-black font-bold py-3 rounded-lg text-[10px] uppercase tracking-widest transition duration-300">
                    BOOK THIS SERVICE
                </a>
            </div>

            <div class="group bg-[#111111] border border-gray-800 p-8 rounded-2xl hover:border-[#f3c193] transition duration-500 flex flex-col justify-between">
                <div>
                    <div class="text-[#f3c193] mb-6">
                        <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3z"/></svg>
                    </div>
                    <h3 class="text-2xl font-serif mb-3">Mobil Super Detailing</h3>
                    <p class="text-gray-500 text-xs leading-relaxed mb-6">Perawatan tingkat tinggi meliputi interior, mesin, dan body treatment menyeluruh.</p>
                    <p class="text-2xl font-serif text-[#f3c193] mb-8">Rp 150.000</p>
                </div>
                <a href="{{ url('/booking?username='.$username.'&jasa=Mobil Super Detailing&harga=150000') }}" 
                    class="block text-center bg-transparent border border-[#f3c193] text-[#f3c193] hover:bg-[#f3c193] hover:text-black font-bold py-3 rounded-lg text-[10px] uppercase tracking-widest transition duration-300">
                    BOOK THIS SERVICE
                </a>
            </div>

        </div>
    </div>
</div>
@endsection