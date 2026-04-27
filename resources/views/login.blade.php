<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CUKIL Lounge & Workshop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0a0a0a] h-screen flex flex-col items-center justify-between text-white">
    
    <div class="flex-grow flex items-center justify-center w-full px-4">
        <div class="bg-[#161616] p-10 rounded-2xl shadow-2xl w-full max-w-[420px] border border-[#262626]">
            
            <div class="text-center mb-10">
                <h1 class="text-4xl italic font-serif font-bold tracking-widest text-[#f3c193] mb-2">CUKIL</h1>
                <p class="text-xs tracking-widest text-gray-400 uppercase">Cucu Kendaraan Kilat</p>
            </div>

            <form action="{{ url('/dashboard') }}" method="GET" class="space-y-6">
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-semibold tracking-[0.15em] text-gray-400 uppercase">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="text" name="username" required
                            class="w-full bg-[#1c1c1c] border border-[#333333] text-sm text-white rounded-lg pl-12 pr-4 py-3.5 focus:border-[#f3c193] focus:ring-0 outline-none transition"
                            placeholder="Enter your username">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-semibold tracking-[0.15em] text-gray-400 uppercase">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="password" name="password" required
                            class="w-full bg-[#1c1c1c] border border-[#333333] text-sm text-white rounded-lg pl-12 pr-4 py-3.5 focus:border-[#f3c193] focus:ring-0 outline-none transition"
                            placeholder="Enter your password">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full flex items-center justify-center space-x-2 bg-[#f3c193] hover:bg-[#e5b283] text-[#0a0a0a] font-bold text-sm py-3.5 rounded-lg transition duration-200">
                    <span>Gas Daftar</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <div class="pb-8">
        <p class="text-[9px] text-gray-600 tracking-[0.3em] uppercase">
            © 2026 CUKIL - Cuci Kendaraan Kilat 
        </p>
    </div>

</body>
</html>