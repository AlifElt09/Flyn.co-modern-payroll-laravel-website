<x-layout title="Partner Profile - flyn.co">
    <div class="space-y-8 pb-12">
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Partner Profile</h1>
                <p class="text-sm font-medium text-slate-400 mt-1">Management of operational identity.</p>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="bg-blue-600 rounded-3xl p-10 text-white shadow-xl shadow-blue-600/20 relative overflow-hidden text-center group">
                    <div class="absolute -right-10 -top-10 h-40 w-40 bg-white/10 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <form id="avatar-form" action="{{ route('dashboard.profile.avatar') }}" method="POST" enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input type="file" id="avatar-upload" name="avatar" accept="image/*" onchange="document.getElementById('avatar-form').submit()">
                        </form>
                        
                        <label for="avatar-upload" class="cursor-pointer block relative w-24 h-24 mx-auto mb-6 group/avatar">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-2xl object-cover shadow-lg mx-auto">
                            @else
                                <div class="h-24 w-24 bg-white/20 rounded-2xl mx-auto flex items-center justify-center text-4xl font-extrabold text-white backdrop-blur-md shadow-lg">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-black/40 rounded-2xl opacity-0 group-hover/avatar:opacity-100 transition-opacity flex items-center justify-center">
                                <i class="fa-solid fa-camera text-white text-xl"></i>
                            </div>
                        </label>
                        <h3 class="text-2xl font-extrabold tracking-tight">{{ $user->name }}</h3>
                        <p class="text-blue-100 font-bold text-xs mt-2">{{ ucfirst($user->role) }} Protocol</p>
                        
                        <div class="mt-8 pt-8 border-t border-white/10 space-y-4">
                            <div class="flex justify-between items-center text-xs font-bold">
                                <span class="text-blue-200">Status</span>
                                <span class="text-lime-300 flex items-center gap-2"><div class="h-1.5 w-1.5 rounded-full bg-lime-300 shadow-[0_0_6px_#bef264]"></div> Active</span>
                            </div>
                            <div class="flex justify-between items-center text-xs font-bold">
                                <span class="text-blue-200">Network</span>
                                <span class="text-white">Flyn Mainnet</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                    <h4 class="text-lg font-bold text-slate-900 mb-6">Identity Configuration</h4>
                    <form action="{{ route('dashboard.profile.update') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block">Partner Name</label>
                                <input type="text" name="name" value="{{ $user->name }}" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-medium text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none" required>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block">Intel Address (Email)</label>
                                <input type="email" name="email" value="{{ $user->email }}" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-medium text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none" required>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block">New Password (Optional)</label>
                                <input type="password" name="password" placeholder="••••••••" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-medium text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block">Confirm New Password</label>
                                <input type="password" name="password_confirmation" placeholder="••••••••" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-medium text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
                            </div>
                        </div>
                        
                        @if ($errors->any())
                            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-600 mt-4">
                                <ul class="list-disc pl-4 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <button type="submit" class="h-12 px-8 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 flex items-center gap-2 mt-4">
                            Sync Identity <i class="fa-solid fa-check text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Avatar form is now auto-submitting via the onchange attribute -->
</x-layout>
