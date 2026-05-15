@props(['href', 'active' => false, 'icon', 'label'])

<a href="{{ $href }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all group {{ $active ? 'bg-black text-white shadow-lg shadow-black/10' : 'text-slate-400 hover:text-black hover:bg-slate-50' }}">
    <div class="w-6 flex justify-center">
        <i class="fa-solid {{ $icon }} text-lg transition-transform group-hover:scale-110"></i>
    </div>
    <span class="text-xs font-bold uppercase tracking-widest">{{ $label }}</span>
    
    @if($active)
        <div class="ml-auto w-1.5 h-1.5 rounded-full bg-white"></div>
    @endif
</a>
