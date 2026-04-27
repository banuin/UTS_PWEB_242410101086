@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#050505] text-white py-16 px-6">
    <div class="max-w-4xl mx-auto space-y-10">
        
        <div class="flex items-center space-x-4 border-l-4 border-[#f3c193] pl-6">
            <div>
                <h2 class="text-3xl font-serif tracking-wide italic">Profil Pengguna</h2>
                <p class="text-gray-500 text-[10px] uppercase tracking-[0.3em]">Manajemen Informasi Akun Premium</p>
            </div>
        </div>

        <div class="bg-[#111111] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
            <div class="h-2 w-full bg-gradient-to-r from-gray-800 via-[#f3c193] to-gray-800"></div>
            
            <div class="p-8 md:p-12">
                <div class="flex flex-col md:flex-row gap-12 items-center md:items-start">
                    
                    <div class="flex flex-col items-center space-y-4">
                        <div class="w-32 h-32 rounded-2xl bg-[#1a1a1a] border border-gray-700 flex items-center justify-center relative group">
                            <span class="text-5xl font-serif italic text-[#f3c193] group-hover:scale-110 transition duration-500">
                                {{ strtoupper(substr($username, 0, 1)) }}
                            </span>
                            <div class="absolute -bottom-2 -right-2 bg-green-500 w-6 h-6 rounded-full border-4 border-[#111111] shadow-lg"></div>
                        </div>
                        <div class="text-center">
                            <span class="text-[10px] font-bold text-[#f3c193] border border-[#f3c193]/30 px-3 py-1 rounded-full uppercase tracking-widest">
                                Premium Member
                            </span>
                        </div>
                    </div>

                    <div class="flex-1 w-full">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Nama Lengkap</label>
                                <div class="bg-[#0a0a0a] border border-gray-800 px-4 py-3 rounded-lg text-sm text-gray-200">
                                    {{ $username }}
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Alamat Email</label>
                                <div class="bg-[#0a0a0a] border border-gray-800 px-4 py-3 rounded-lg text-sm text-gray-200">
                                    {{ strtolower(str_replace(' ', '', $username)) }}@cukil.com
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Member Sejak</label>
                                <div class="bg-[#0a0a0a] border border-gray-800 px-4 py-3 rounded-lg text-sm text-gray-200 italic">
                                    {{ date('d F Y') }}
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Jenis Kelamin</label>
                                <div class="bg-[#0a0a0a] border border-gray-800 px-4 py-3 rounded-lg text-sm text-gray-200">
                                    Laki-laki
                                </div>
                            </div>

                        </div>

                        <div class="mt-12 flex flex-col md:flex-row gap-4 border-t border-gray-800 pt-8">
                            <button class="flex-1 bg-[#f3c193] text-black font-bold py-3 rounded text-[10px] uppercase tracking-widest hover:bg-[#e5b283] transition">
                                Edit Profil
                            </button>
                            <a href="{{ url('/') }}" class="flex-1 border border-gray-700 text-gray-400 font-bold py-3 rounded text-[10px] text-center uppercase tracking-widest hover:bg-red-900/10 hover:text-red-500 hover:border-red-900 transition">
                                Keluar Darisini Sekarang!
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="bg-[#111111]/50 border border-gray-800 p-6 rounded-xl flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <p class="text-[10px] text-gray-500 uppercase tracking-widest font-medium">Status Akun: Aktif & Terverifikasi</p>
            </div>
            <p class="text-[10px] text-gray-600 italic">CUKIL Garage Management System v1.0</p>
        </div>

    </div>
</div>
@endsection