<x-layout title="Team Engine - flyn.co">
    <div class="space-y-8 pb-12">
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Team Engine</h1>
                <p class="text-sm font-medium text-slate-400 mt-1">Operational intelligence directory.</p>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-900">Active Intelligence Partners</h3>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold">{{ count($teamMembers) }} Total</span>
                </div>
                <div class="divide-y divide-slate-50">
                    @forelse($teamMembers as $member)
                        <div class="px-8 py-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-slate-50/50 transition-all gap-4">
                            <div class="flex items-center gap-4">
                                @if($member->avatar)
                                    <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" class="h-12 w-12 rounded-xl object-cover shadow-sm border border-slate-100">
                                @else
                                    <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg font-bold border border-blue-100">
                                        {{ substr($member->name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $member->name }} @if(auth()->id() === $member->id) <span class="text-xs font-semibold text-slate-400 font-normal ml-1">(You)</span> @endif</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $member->email }} • Joined {{ $member->created_at->format('M Y') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 self-end sm:self-auto">
                                <div class="px-3 py-1 bg-lime-50 text-lime-600 rounded-lg text-xs font-bold flex items-center gap-2 border border-lime-100">
                                    <div class="h-1.5 w-1.5 rounded-full bg-lime-500 shadow-[0_0_6px_#84cc16]"></div>
                                    {{ ucfirst($member->role) }}
                                </div>
                                @if(auth()->user()->role === 'admin' && auth()->id() !== $member->id)
                                    <form action="{{ route('dashboard.team.remove', $member->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this partner from the team?');">
                                        @csrf
                                        <button type="submit" class="h-8 w-8 bg-white border border-slate-200 text-slate-400 hover:bg-red-50 hover:text-red-500 hover:border-red-200 rounded-lg transition-colors flex items-center justify-center">
                                            <i class="fa-solid fa-user-minus text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-slate-400 text-sm">No partners found.</div>
                    @endforelse
                </div>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="bg-blue-600 rounded-3xl p-8 text-white shadow-xl shadow-blue-600/20 relative overflow-hidden h-fit group">
                <div class="absolute -right-10 -top-10 h-32 w-32 bg-white/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-700"></div>
                <div class="relative z-10 text-center">
                    <div class="h-16 w-16 bg-white/20 rounded-2xl flex items-center justify-center text-2xl backdrop-blur-md mb-6 mx-auto">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <h3 class="text-xl font-extrabold tracking-tight mb-2">Expand Protocol</h3>
                    <p class="text-sm font-medium text-blue-100 mb-8">Share this key to invite new partners to the team.</p>
                    
                    <div class="space-y-4">
                        <div class="h-14 bg-white/10 rounded-xl flex items-center justify-center font-mono text-lg font-bold tracking-widest text-white backdrop-blur-md border border-white/20">
                            {{ auth()->user()->team->invite_code }}
                        </div>
                        <button onclick="copyInviteCode('{{ auth()->user()->team->invite_code }}')" class="h-12 w-full bg-lime-400 text-slate-900 rounded-xl text-sm font-bold hover:bg-lime-500 transition-all shadow-lg shadow-lime-400/20 flex items-center justify-center gap-2">
                            Copy Protocol <i class="fa-solid fa-copy text-slate-900/60"></i>
                        </button>
                        <form action="{{ route('team.reset-code') }}" method="POST">
                            @csrf
                            <button type="submit" class="h-12 w-full bg-white/10 text-white rounded-xl text-sm font-bold hover:bg-white/20 transition-all border border-white/20 flex items-center justify-center gap-2">
                                Reset Protocol <i class="fa-solid fa-rotate-right text-white/60"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        function copyInviteCode(code) {
            if (navigator.clipboard && window.isSecureContext) {
                // Use the modern Clipboard API if available and secure
                navigator.clipboard.writeText(code).then(() => {
                    alert('Protocol copied to clipboard!');
                });
            } else {
                // Fallback for HTTP testing environments (like .test domains)
                const textArea = document.createElement("textarea");
                textArea.value = code;
                textArea.style.position = "fixed";
                textArea.style.left = "-999999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                try {
                    document.execCommand('copy');
                    alert('Protocol copied to clipboard!');
                } catch (err) {
                    alert('Failed to copy. Please copy the code manually.');
                }
                document.body.removeChild(textArea);
            }
        }
    </script>
</x-layout>
