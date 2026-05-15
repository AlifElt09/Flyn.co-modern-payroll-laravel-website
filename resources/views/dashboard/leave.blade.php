<x-layout title="Leave Center - flyn.co">
    <div class="space-y-8 pb-12">
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Leave Center</h1>
                <p class="text-sm font-medium text-slate-400 mt-1">Manage team leaves and time off.</p>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-blue-600 p-8 rounded-3xl shadow-xl shadow-blue-600/20 text-white relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 h-32 w-32 bg-white/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="h-12 w-12 bg-white/20 rounded-2xl flex items-center justify-center text-xl backdrop-blur-md mb-6">
                        <i class="fa-solid fa-umbrella-beach"></i>
                    </div>
                    <p class="text-sm font-medium text-blue-100 mb-1">{{ auth()->user()->role === 'admin' ? 'Total Approved Leaves' : 'My Approved Leaves' }}</p>
                    <h3 class="text-3xl font-extrabold tracking-tight">{{ auth()->user()->role === 'admin' && isset($allLeaves) ? $allLeaves->where('status', 'approved')->count() : $leaves->where('status', 'approved')->count() }} <span class="text-lg font-medium text-blue-200">Requests</span></h3>
                </div>
            </div>
            
            <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm">
                <div class="h-12 w-12 bg-amber-50 rounded-2xl flex items-center justify-center text-xl text-amber-500 mb-6">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <p class="text-sm font-medium text-slate-400 mb-1">Pending Approval</p>
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ auth()->user()->role === 'admin' && isset($allLeaves) ? $allLeaves->where('status', 'pending')->count() : $leaves->where('status', 'pending')->count() }} <span class="text-lg font-medium text-slate-400">Requests</span></h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 mb-6">New Leave Request</h3>
                    <form action="{{ route('leave.request') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-xs font-bold text-slate-500 mb-2 block">Reason</label>
                            <input type="text" name="reason" placeholder="e.g. Vacation" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-medium text-slate-900 focus:ring-2 focus:ring-blue-600 outline-none" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block">Start</label>
                                <input type="date" name="start_date" value="{{ date('Y-m-d') }}" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-medium text-slate-900 focus:ring-2 focus:ring-blue-600 outline-none" required>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block">End</label>
                                <input type="date" name="end_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-medium text-slate-900 focus:ring-2 focus:ring-blue-600 outline-none" required>
                            </div>
                        </div>
                        <button type="submit" class="h-12 w-full bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 mt-2">Submit Request</button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-slate-900">My Request History</h3>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @forelse($leaves as $leave)
                            <div class="px-8 py-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-slate-50/50 transition-all gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 shrink-0 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $leave->reason }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('M d, Y') }}</p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-widest font-bold self-start sm:self-auto
                                    {{ $leave->status === 'approved' ? 'bg-lime-100 text-lime-700' : '' }}
                                    {{ $leave->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $leave->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                ">
                                    {{ $leave->status }}
                                </span>
                            </div>
                        @empty
                            <div class="p-12 text-center text-slate-400 text-sm">No leave requests found.</div>
                        @endforelse
                    </div>
                </div>
                
                @if(auth()->user()->role === 'admin' && isset($allLeaves))
                    <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
                        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900">Team Leave Requests</h3>
                            <span class="px-3 py-1 bg-slate-50 text-slate-500 rounded-lg text-xs font-bold border border-slate-100">{{ count($allLeaves) }} Total</span>
                        </div>
                        <div class="divide-y divide-slate-50">
                            @foreach($allLeaves as $l)
                                <div class="px-8 py-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-slate-50/50 transition-all gap-4">
                                    <div class="flex items-center gap-4">
                                        @if($l->user->avatar)
                                            <img src="{{ asset('storage/' . $l->user->avatar) }}" alt="{{ $l->user->name }}" class="h-10 w-10 shrink-0 rounded-xl object-cover shadow-sm border border-slate-100">
                                        @else
                                            <div class="h-10 w-10 shrink-0 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold border border-blue-100">
                                                {{ substr($l->user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ $l->user->name }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">{{ $l->reason }} • {{ \Carbon\Carbon::parse($l->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($l->end_date)->format('M d') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-end gap-2 self-end sm:self-auto">
                                        <span class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-widest font-bold 
                                            {{ $l->status === 'approved' ? 'bg-lime-100 text-lime-700' : '' }}
                                            {{ $l->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                            {{ $l->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                        ">
                                            {{ $l->status }}
                                        </span>
                                        
                                        @if($l->status === 'pending')
                                            <form action="{{ route('dashboard.leave.process', [$l->id, 'approve']) }}" method="POST">
                                                @csrf
                                                <button class="h-8 w-8 bg-lime-100 text-lime-600 hover:bg-lime-400 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-check text-xs"></i></button>
                                            </form>
                                            <form action="{{ route('dashboard.leave.process', [$l->id, 'reject']) }}" method="POST">
                                                @csrf
                                                <button class="h-8 w-8 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-xmark text-xs"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
