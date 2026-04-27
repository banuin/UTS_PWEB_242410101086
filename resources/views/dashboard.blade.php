@extends('layouts.app')

@section('content')
<div class="min-h-screen text-white bg-[#050505]">
    
    <section class="container mx-auto px-6 py-16 flex flex-col md:flex-row items-center gap-12">
        <div class="md:w-1/2 space-y-8">
            <div class="space-y-2">
                <p class="text-[#f3c193] text-xs font-bold tracking-[0.3em] uppercase">Perawatan Kendaraan Anda</p>
                <h1 class="text-5xl md:text-6xl font-serif italic leading-tight">
                    Cuci Motor.<br>
                    <span class="text-[#f3c193]">Cuci Mobil.</span>
                </h1>
            </div>
            
            <p class="text-gray-400 text-sm leading-relaxed max-w-md">
                One Stop Service Solution untuk semua kebutuhan perawatan estetika kendaraan anda. Mulai dari Cuci, Polishing, Detailing hingga Coating bisa anda dapatkan disini. GASS TROSSS!!!
            </p>

            <a href="{{ url('/katalog?username='.$username.'&service=Mobil&price=45000') }}" class="inline-flex items-center space-x-3 bg-[#f3c193] hover:bg-[#e5b283] text-black font-bold py-4 px-8 rounded-sm transition duration-300">
                <span class="text-sm uppercase tracking-wider">Booking Sekarang</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>

        <div class="md:w-1/2 relative">
            <div class="absolute inset-0 bg-gradient-to-t from-[#050505] via-transparent to-transparent z-10"></div>
            <img src="{{ asset('gambar/cuci.jpg') }}" alt="cuci motor" class="rounded-xl shadow-2xl grayscale hover:grayscale-0 transition duration-700 relative z-0">
        </div>
    </section>

    <section class="container mx-auto px-6 py-20">
        <div class="text-center mb-16 space-y-4">
            <h2 class="text-4xl font-serif italic">Jasa Kita</h2>
            <p class="text-gray-500 text-sm max-w-lg mx-auto">
                Silahkan booking beberapa jasa perawatan kendaraan kita.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="group bg-[#111111] border border-gray-900 p-10 rounded-lg hover:border-[#f3c193]/30 transition duration-500 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-blue-900/20 text-blue-400 flex items-center justify-center rounded mb-8 group-hover:scale-110 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                    </div>
                    <h3 class="text-2xl font-serif mb-4">Cuci Mobil Extra</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-10">
                        Cuci kendaraan disini langsung kinclong 1 tahun.
                    </p>
                    <div class="flex justify-between items-center pt-6 border-t border-gray-800">
                        <span class="text-[10px] tracking-widest text-gray-500 uppercase">Start dari 50.000</span>
                        <a href="{{ url('/katalog?username='.$username.'&service=Mobil&price=45000') }}" class="text-xs uppercase tracking-widest text-[#f3c193] font-bold flex items-center group-hover:translate-x-1 transition">
                            Booking Disini <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </div>
                <div class="absolute bottom-[-20px] right-[-20px] opacity-[0.02] text-white">
                    <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                </div>
            </div>

            <div class="group bg-[#111111] border border-gray-900 p-10 rounded-lg hover:border-[#f3c193]/30 transition duration-500 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-12 h-12 bg-orange-900/20 text-orange-400 flex items-center justify-center rounded mb-8 group-hover:scale-110 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M21 15c0-1.1-.9-2-2-2h-3l-2-2H8l-2 2H3c-1.1 0-2 .9-2 2v2c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2v-2zm-12.5 1c-.83 0-1.5-.67-1.5-1.5S7.67 13 8.5 13s1.5.67 1.5 1.5S9.33 16 8.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
                    </div>
                    <h3 class="text-2xl font-serif mb-4">Cuci Motor Cepat</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-10">
                        Cuci kendaraan disini langsung kinclong 1 tahun.
                    </p>
                    <div class="flex justify-between items-center pt-6 border-t border-gray-800">
                        <span class="text-[10px] tracking-widest text-gray-500 uppercase">Start dari 30.000</span>
                        <a href="{{ url('/katalog?username='.$username.'&service=Mobil&price=45000') }}" class="text-xs uppercase tracking-widest text-[#f3c193] font-bold flex items-center group-hover:translate-x-1 transition">
                            Booking Disini <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </div>
                <div class="absolute bottom-[-20px] right-[-20px] opacity-[0.02] text-white">
                    <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M19 7c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm-14 0c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3z"/></svg>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection