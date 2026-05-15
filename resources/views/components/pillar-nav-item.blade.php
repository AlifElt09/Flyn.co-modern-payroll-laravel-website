@props(['href', 'active' => false, 'icon'])

<a href="{{ $href }}" class="h-12 w-12 flex items-center justify-center rounded-2xl transition-all relative group {{ $active ? 'text-white' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
    <i class="{{ $icon }} nav-icon {{ $active ? 'text-blue-400 scale-110' : '' }}"></i>
    
    @if($active)
        <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-1.5 h-6 bg-blue-600 rounded-full shadow-lg shadow-blue-600/50"></div>
    @endif
    
    <!-- Tooltip style on hover could be added here if needed -->
</a>
