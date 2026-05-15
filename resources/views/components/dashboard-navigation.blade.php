@props([
    'type' => 'shell', // shell, link, stat
    'href' => '#',
    'active' => false,
    'icon' => '',
    'label' => '',
    'value' => '',
    'trend' => '',
    'count' => 0,
    'pendingLeave' => 0
])

@if($type === 'shell')
    <!-- Desktop Floating Pillar Sidebar -->
    <aside class="hidden lg:flex flex-col w-20 bg-white/80 backdrop-blur-xl rounded-[2.5rem] border border-white shadow-[0_20px_50px_-20px_rgba(0,0,0,0.15)] m-3 sticky top-3 h-[calc(100vh-1.5rem)] flex-shrink-0 overflow-hidden items-center py-8 z-50">
        <!-- Brand Logo Trigger (Top) -->
        <div class="mb-auto">
            <a href="{{ route('home') }}" class="group relative flex items-center justify-center">
                <div class="h-11 w-11 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-[0_8px_16px_-4px_rgba(37,99,235,0.4)] transition-all duration-500 group-hover:rotate-[15deg] group-hover:scale-110">
                    <svg class="h-5.5 w-5.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="3"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                </div>
                <!-- Tooltip -->
                <span class="absolute left-full ml-5 px-3 py-1.5 bg-slate-900/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-[0.15em] rounded-xl opacity-0 translate-x-[-8px] group-hover:opacity-100 group-hover:translate-x-0 transition-all whitespace-nowrap pointer-events-none shadow-2xl">
                    Back to Home
                </span>
            </a>
        </div>

        <!-- Navigation Icons (Centered) -->
        <nav class="flex-1 flex flex-col items-center justify-center gap-4 w-full px-2">
            <x-dashboard-navigation type="link" href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="fa-house" label="Overview" />
            <x-dashboard-navigation type="link" href="{{ route('payroll.index') }}" :active="request()->routeIs('payroll.*')" icon="fa-receipt" label="Payroll" />
            <x-dashboard-navigation type="link" href="{{ route('team.index') }}" :active="request()->routeIs('team.*')" icon="fa-users" label="Team Engine" />
            <x-dashboard-navigation type="link" href="{{ route('finance.index') }}" :active="request()->routeIs('finance.*')" icon="fa-chart-pie" label="Finance" />
            <x-dashboard-navigation type="link" href="{{ route('leave.index') }}" :active="request()->routeIs('leave.*')" icon="fa-calendar" label="Leave Center" :count="$pendingLeave" />
        </nav>

        <!-- Bottom Actions & Profile -->
        <div class="mt-auto flex flex-col items-center gap-4 pt-4 border-t border-slate-100/50 w-full px-2">
            <x-dashboard-navigation type="link" href="{{ route('profile.index') }}" :active="request()->routeIs('profile.*')" icon="fa-gear" label="Settings" />
            
            <form method="POST" action="{{ route('logout') }}" class="group relative">
                @csrf
                <button type="submit" class="h-11 w-11 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                    <i class="fa-solid fa-arrow-right-from-bracket text-base"></i>
                </button>
                <span class="absolute left-full ml-5 px-3 py-1.5 bg-red-500 text-white text-[10px] font-black uppercase tracking-[0.15em] rounded-xl opacity-0 translate-x-[-8px] group-hover:opacity-100 group-hover:translate-x-0 transition-all whitespace-nowrap pointer-events-none shadow-2xl">
                    Sign Out
                </span>
            </form>

            <div class="group relative mt-1">
                <a href="{{ route('profile.index') }}" class="block p-0.5 rounded-full bg-gradient-to-tr from-blue-600 to-lime-400">
                    <div class="p-0.5 bg-white rounded-full">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-9 w-9 rounded-full object-cover shadow-inner">
                        @else
                            <div class="h-9 w-9 rounded-full bg-slate-900 text-lime-400 flex items-center justify-center font-bold text-[10px]">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </a>
                <div class="absolute left-full bottom-0 ml-5 p-4 bg-white/90 backdrop-blur-xl border border-white shadow-[0_20px_50px_-10px_rgba(0,0,0,0.2)] rounded-3xl opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all pointer-events-none z-50 min-w-[180px]">
                    <div class="flex items-center gap-2.5 mb-2.5">
                        <div class="h-9 w-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-xs">
                             {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-[9px] font-bold text-blue-600 uppercase tracking-widest mt-1">{{ auth()->user()->role }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Mobile Floating Bottom Navigation -->
    <div class="lg:hidden fixed bottom-6 left-6 right-6 bg-white rounded-[2rem] shadow-[0_10px_40px_rgba(0,0,0,0.08)] z-50 px-8 py-4 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center w-12 h-12 transition-all {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-slate-400 hover:text-slate-600' }}">
            <i class="fa-solid fa-house text-2xl"></i>
        </a>
        <a href="{{ route('payroll.index') }}" class="flex flex-col items-center justify-center w-12 h-12 transition-all {{ request()->routeIs('payroll.*') ? 'text-blue-600' : 'text-slate-400 hover:text-slate-600' }}">
            <i class="fa-solid fa-receipt text-2xl"></i>
        </a>
        
        <!-- Center Action Button -->
        <div class="relative -mt-8">
            <button onclick="document.getElementById('mobile-menu').classList.remove('translate-y-full')" class="flex items-center justify-center h-16 w-16 bg-blue-600 text-white rounded-full transition-transform active:scale-95 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </button>
        </div>

        <a href="{{ route('leave.index') }}" class="relative flex flex-col items-center justify-center w-12 h-12 transition-all {{ request()->routeIs('leave.*') ? 'text-blue-600' : 'text-slate-400 hover:text-slate-600' }}">
            <i class="fa-solid fa-calendar text-2xl"></i>
            @if($pendingLeave > 0)
                <span class="absolute top-1.5 right-1.5 h-2.5 w-2.5 bg-lime-400 border-2 border-white rounded-full"></span>
            @endif
        </a>
        <a href="{{ route('profile.index') }}" class="flex flex-col items-center justify-center w-12 h-12 transition-all {{ request()->routeIs('profile.*') ? 'text-blue-600' : 'text-slate-400 hover:text-slate-600' }}">
            <i class="fa-solid fa-user-gear text-2xl"></i>
        </a>
    </div>

    <!-- Mobile Full Menu Overlay -->
    <div id="mobile-menu" class="lg:hidden fixed inset-0 z-[60] bg-white transform translate-y-full transition-transform duration-300 flex flex-col">
        <div class="h-16 flex items-center justify-between px-6 border-b border-slate-50">
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-slate-900">flyn<span class="text-blue-600">.co</span></a>
            <button onclick="document.getElementById('mobile-menu').classList.add('translate-y-full')" class="h-10 w-10 flex items-center justify-center bg-slate-50 rounded-full text-slate-500">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-6 space-y-6 pb-24">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Main Navigation</p>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('dashboard') }}" class="p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold text-sm flex flex-col gap-3">
                        <i class="fa-solid fa-house text-blue-600 text-xl"></i> Overview
                    </a>
                    <a href="{{ route('payroll.index') }}" class="p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold text-sm flex flex-col gap-3">
                        <i class="fa-solid fa-receipt text-blue-600 text-xl"></i> Payroll
                    </a>
                    <a href="{{ route('team.index') }}" class="p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold text-sm flex flex-col gap-3">
                        <i class="fa-solid fa-users text-blue-600 text-xl"></i> Team Engine
                    </a>
                </div>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Strategic Tools</p>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('finance.index') }}" class="p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold text-sm flex flex-col gap-3">
                        <i class="fa-solid fa-chart-pie text-lime-600 text-xl"></i> Finance
                    </a>
                    <a href="{{ route('leave.index') }}" class="p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold text-sm flex flex-col gap-3 relative">
                        @if($pendingLeave > 0)
                            <span class="absolute top-3 right-3 h-2.5 w-2.5 bg-lime-400 rounded-full"></span>
                        @endif
                        <i class="fa-solid fa-calendar text-lime-600 text-xl"></i> Leave Center
                    </a>
                    <a href="{{ route('profile.index') }}" class="p-4 rounded-2xl bg-slate-50 text-slate-900 font-bold text-sm flex flex-col gap-3">
                        <i class="fa-solid fa-user-gear text-lime-600 text-xl"></i> Settings
                    </a>
                </div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" class="pt-6 border-t border-slate-100">
                @csrf
                <button type="submit" class="w-full h-14 bg-red-50 text-red-600 rounded-2xl text-sm font-bold flex items-center justify-center gap-2">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
                </button>
            </form>
        </div>
    </div>

    @once
        @push('dashboard-header')
            <header class="h-20 lg:h-24 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-30 bg-[#F8FAFC]/80 backdrop-blur-md">
                <div class="flex items-center gap-4 flex-1">
                    <div class="flex items-center gap-2.5 lg:hidden mr-4">
                        <div class="h-8 w-8 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-sm">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="3"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4 lg:gap-6">
                    <div class="flex items-center gap-4 pl-4 lg:pl-6 border-l border-slate-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] font-semibold text-blue-600 uppercase mt-1.5 tracking-wider">{{ auth()->user()->role }}</p>
                        </div>
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-10 w-10 rounded-xl object-cover shadow-xl shadow-slate-900/10">
                        @else
                            <div class="h-10 w-10 rounded-xl bg-slate-900 text-lime-400 flex items-center justify-center font-bold text-sm shadow-xl shadow-slate-900/10">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
            </header>
        @endpush
    @endonce
@elseif($type === 'link')
<!-- Minimalist Sidebar Link -->
<a href="{{ $href }}" class="group relative flex items-center justify-center h-12 w-12 rounded-2xl transition-all duration-500 {{ $active ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20 ring-1 ring-blue-400 ring-offset-2 scale-105' : 'text-slate-400 hover:bg-slate-50 hover:text-blue-600' }}">
    <i class="fa-solid {{ $icon }} text-xl transition-all duration-500 group-hover:scale-110"></i>
    
    <!-- Tooltip -->
    <span class="absolute left-full ml-6 px-4 py-2 bg-slate-900/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl opacity-0 translate-x-[-10px] group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 whitespace-nowrap pointer-events-none z-50 shadow-2xl">
        {{ $label }}
    </span>

    @if($count > 0)
        <span class="absolute -top-1.5 -right-1.5 h-5 min-w-[20px] px-1.5 flex items-center justify-center rounded-full bg-lime-400 text-slate-900 text-[10px] font-black border-2 border-white shadow-sm">
            {{ $count }}
        </span>
    @endif
</a>

@elseif($type === 'stat')
    <!-- Refined Stat Card -->
    <div class="bg-white border border-slate-200/60 p-6 rounded-2xl hover:border-blue-200 transition-all shadow-sm group">
        <div class="flex justify-between items-start mb-6">
            <div class="h-10 w-10 bg-slate-900 text-white rounded-xl flex items-center justify-center text-sm shadow-lg shadow-slate-900/10 group-hover:scale-110 transition-transform">
                <i class="fa-solid {{ $icon }}"></i>
            </div>
            @if($trend)
                <div class="flex items-center gap-1.5 px-2 py-1 rounded-lg {{ str_contains($trend, '+') ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} text-[10px] font-bold">
                    {{ $trend }}
                </div>
            @endif
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $label }}</p>
        <h3 class="text-2xl font-bold text-slate-900 tracking-tight mt-1">{{ $value }}</h3>
    </div>
@endif
