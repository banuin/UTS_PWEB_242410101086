<nav class="bg-[#020617] text-white border-b border-slate-800">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <span class="text-yellow-500 text-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                </svg>
            </span>
            <span class="text-2xl font-serif italic font-bold tracking-wider">CUKIL</span>
        </div>

        <div class="hidden md:flex space-x-12 text-sm font-medium">
            <a href="{{ url('/dashboard?username='.$username) }}" 
            class="{{ request()->is('dashboard') ? 'text-yellow-500 border-b-2 border-yellow-500 pb-1' : 'text-slate-400 hover:text-white transition' }}">
            Dashboard
            </a>

            <a href="{{ url('/pengelolaan?username='.$username) }}" 
            class="{{ request()->is('pengelolaan') ? 'text-yellow-500 border-b-2 border-yellow-500 pb-1' : 'text-slate-400 hover:text-white transition' }}">
            Antrian
            </a>

            <a href="{{ url('/profil?username='.$username) }}" 
            class="{{ request()->is('profil') ? 'text-yellow-500 border-b-2 border-yellow-500 pb-1' : 'text-slate-400 hover:text-white transition' }}">
            Profil
            </a>
        </div>

        <div class="flex items-center space-x-6">
            <div class="flex items-center space-x-2 text-slate-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm">{{ $username }}</span>
            </div>
            <a href="{{ url('/') }}" class="flex items-center space-x-1 border border-slate-700 px-4 py-1.5 rounded-lg text-yellow-500 text-sm hover:bg-slate-900 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                </svg>
                <span>Logout</span>
            </a>
        </div>
    </div>
</nav>