<div>
    <!-- Desktop Sticky Pill Navbar -->
    <div class="fixed top-6 left-1/2 z-50 w-[calc(100%-3rem)] max-w-7xl -translate-x-1/2 hidden md:block transition-all">
        <header class="flex h-22 w-full items-center justify-between rounded-full border border-slate-200/40 bg-white/70 px-10 backdrop-blur-2xl shadow-[0_8px_32px_rgba(0,0,0,0.04)] transition-all hover:shadow-[0_8px_40px_rgba(0,0,0,0.08)]">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20 transition-transform hover:rotate-6">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                </div>
                <span class="text-2xl font-black tracking-tight text-slate-900">flyn<span class="text-blue-600">.co</span></span>
            </div>
            
            <nav class="flex items-center gap-12">
                <a href="/#about" class="group relative text-base font-bold text-slate-500 transition-all hover:text-slate-900">
                    About
                    <span class="absolute -bottom-2 left-0 w-full h-0.5 bg-blue-600 scale-x-0 origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
                </a>
                <a href="/#features" class="group relative text-base font-bold text-slate-500 transition-all hover:text-slate-900">
                    Features
                    <span class="absolute -bottom-2 left-0 w-full h-0.5 bg-blue-600 scale-x-0 origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
                </a>
                <a href="/#how-it-works" class="group relative text-base font-bold text-slate-500 transition-all hover:text-slate-900">
                    How it works
                    <span class="absolute -bottom-2 left-0 w-full h-0.5 bg-blue-600 scale-x-0 origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
                </a>
                <a href="/#reviews" class="group relative text-base font-bold text-slate-500 transition-all hover:text-slate-900">
                    Reviews
                    <span class="absolute -bottom-2 left-0 w-full h-0.5 bg-blue-600 scale-x-0 origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
                </a>
            </nav>
            
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex h-12 items-center justify-center rounded-full bg-blue-600 px-8 text-sm font-black text-white transition-all hover:bg-blue-700 hover:shadow-2xl hover:shadow-blue-600/30 hover:-translate-y-1">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="group relative text-base font-bold text-slate-500 transition-all hover:text-slate-900 mr-4">
                        Log in
                        <span class="absolute -bottom-2 left-0 w-full h-0.5 bg-blue-600 scale-x-0 origin-left transition-transform duration-300 group-hover:scale-x-100"></span>
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex h-12 items-center justify-center rounded-full bg-slate-900 px-8 text-sm font-black text-white transition-all hover:bg-slate-800 hover:shadow-2xl hover:shadow-slate-900/30 hover:-translate-y-1">
                            Get Started
                        </a>
                    @endif
                @endauth
            </div>
        </header>
    </div>

    <!-- Mobile Bottom Navbar (Floating) -->
    <div class="fixed bottom-6 left-6 right-6 z-50 md:hidden rounded-[2rem] border border-slate-200/40 bg-white/80 backdrop-blur-2xl shadow-[0_8px_32px_rgba(0,0,0,0.08)] pb-safe">
        <div class="flex items-center justify-around h-20 px-4">
            <a href="/" class="flex flex-col items-center justify-center w-full h-full text-slate-400 hover:text-blue-600 transition-all">
                <svg class="h-6 w-6 mb-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span class="text-[10px] font-bold">Home</span>
            </a>
            <a href="#about" class="flex flex-col items-center justify-center w-full h-full text-slate-400 hover:text-blue-600 transition-all">
                <svg class="h-6 w-6 mb-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                <span class="text-[10px] font-bold">About</span>
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center w-full h-full text-white relative -top-6">
                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-blue-600 text-white shadow-2xl shadow-blue-600/40 border-[6px] border-white transition-transform hover:scale-110 active:scale-95">
                        <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    </div>
                </a>
            @else
                <a href="{{ route('register') }}" class="flex flex-col items-center justify-center w-full h-full text-slate-900 relative -top-6">
                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-lime-400 text-slate-900 shadow-2xl shadow-lime-400/40 border-[6px] border-white transition-transform hover:scale-110 active:scale-95">
                        <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </div>
                </a>
            @endauth
            <a href="#features" class="flex flex-col items-center justify-center w-full h-full text-slate-400 hover:text-blue-600 transition-all">
                <svg class="h-6 w-6 mb-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                <span class="text-[10px] font-bold">Tools</span>
            </a>
            @auth
                <a href="#" class="flex flex-col items-center justify-center w-full h-full text-slate-400 hover:text-blue-600 transition-all">
                    <svg class="h-6 w-6 mb-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span class="text-[10px] font-bold">Account</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="flex flex-col items-center justify-center w-full h-full text-slate-400 hover:text-blue-600 transition-all">
                    <svg class="h-6 w-6 mb-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                    <span class="text-[10px] font-bold">Login</span>
                </a>
            @endauth
        </div>
    </div>
</div>
