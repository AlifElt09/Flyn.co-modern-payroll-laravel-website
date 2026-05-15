<x-layout title="{{ auth()->user()->role === 'admin' ? 'Payroll Hub' : 'My Payouts' }} - flyn.co">
    <div class="space-y-8 pb-12">
        <div x-data="{ open: false }">
            <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">{{ auth()->user()->role === 'admin' ? 'Payroll Hub' : 'My Payouts' }}</h1>
                    <p class="text-sm font-medium text-slate-400 mt-1">{{ auth()->user()->role === 'admin' ? 'Capital distribution management.' : 'Your personal capital requests and history.' }}</p>
                </div>
                <button @click="open = true" class="h-12 px-8 bg-blue-600 text-white rounded-2xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 flex items-center gap-2">
                    <i class="fa-solid fa-plus text-xs"></i> {{ auth()->user()->role === 'admin' ? 'Manual Disbursement' : 'Request Payout' }}
                </button>
            </header>

            <!-- Payroll Request Modal -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
                 style="display: none;">
                <div @click.away="open = false" class="bg-white rounded-[2.5rem] w-full max-w-lg shadow-2xl border border-slate-100 overflow-hidden">
                    <div class="px-10 pt-10 pb-6 flex items-center justify-between">
                        <h3 class="text-2xl font-bold text-slate-900">{{ auth()->user()->role === 'admin' ? 'Manual Disbursement' : 'New Payout Request' }}</h3>
                        <button @click="open = false" class="h-10 w-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:text-slate-900 transition-colors">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    
                    <form action="{{ route('dashboard.payroll.request') }}" method="POST" class="px-10 pb-10 space-y-6">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block uppercase tracking-widest">Amount (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                                    <input type="number" name="amount" placeholder="5.000.000" class="h-14 w-full pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-2xl text-lg font-bold focus:ring-2 focus:ring-blue-600 focus:outline-none transition-all" required>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block uppercase tracking-widest">Reason / Notes</label>
                                <input type="text" name="notes" placeholder="e.g. Monthly Salary" class="h-14 w-full px-5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-2 focus:ring-blue-600 focus:outline-none transition-all" required>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block uppercase tracking-widest">Expected Date</label>
                                <input type="date" name="payroll_date" value="{{ date('Y-m-d') }}" class="h-14 w-full px-5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-2 focus:ring-blue-600 focus:outline-none transition-all" required title="Select Payroll Date">
                            </div>
                        </div>
                        <div class="pt-4 flex gap-3">
                            <button type="button" @click="open = false" class="flex-1 h-14 bg-slate-50 text-slate-500 rounded-2xl text-sm font-bold hover:bg-slate-100 transition-all">Cancel</button>
                            <button type="submit" class="flex-[2] h-14 bg-blue-600 text-white rounded-2xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">
                                {{ auth()->user()->role === 'admin' ? 'Disburse Funds' : 'Submit Request' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-{{ auth()->user()->role === 'admin' ? '3' : '2' }} gap-6">
            <!-- Total Received / Disbursement -->
            <div class="bg-blue-600 p-8 rounded-3xl shadow-xl shadow-blue-600/20 text-white relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 h-32 w-32 bg-white/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="h-12 w-12 bg-white/20 rounded-2xl flex items-center justify-center text-xl backdrop-blur-md mb-6">
                        <i class="fa-solid fa-money-check-dollar"></i>
                    </div>
                    <p class="text-sm font-medium text-blue-100 mb-1">{{ auth()->user()->role === 'admin' ? 'Total Disbursement' : 'Total Received' }}</p>
                    <h3 class="text-3xl font-extrabold tracking-tight">Rp {{ number_format($payrollRequests->whereIn('status', ['paid', 'approved'])->sum('amount'), 0, ',', '.') }}</h3>
                </div>
            </div>
            
            <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm">
                <div class="h-12 w-12 bg-amber-50 rounded-2xl flex items-center justify-center text-xl text-amber-500 mb-6">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <p class="text-sm font-medium text-slate-400 mb-1">Pending Payouts</p>
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">Rp {{ number_format($payrollRequests->where('status', 'pending')->sum('amount'), 0, ',', '.') }}</h3>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm relative overflow-hidden group hover:border-blue-100 transition-colors">
                <div class="flex items-center justify-between mb-6">
                    <div class="h-12 w-12 bg-lime-50 rounded-2xl flex items-center justify-center text-xl text-lime-500 transition-colors">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-400 mb-1">Remaining Budget</p>
                <h3 class="text-3xl font-extrabold tracking-tight text-slate-900">Rp {{ number_format(auth()->user()->team->budget / 1000000, 1) }}M</h3>
            </div>
            @endif
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">{{ auth()->user()->role === 'admin' ? 'Payout History' : 'My Request History' }}</h3>
                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold">{{ count($payrollRequests) }} Requests</span>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($payrollRequests as $req)
                    <div class="px-8 py-6 flex items-center justify-between hover:bg-slate-50/50 transition-all">
                        <div class="flex items-center gap-4">
                            @if(auth()->user()->role === 'admin')
                                @if($req->user->avatar)
                                    <img src="{{ asset('storage/' . $req->user->avatar) }}" alt="{{ $req->user->name }}" class="h-10 w-10 rounded-xl object-cover shadow-sm border border-slate-100">
                                @else
                                    <div class="h-10 w-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center text-sm font-bold">
                                        {{ substr($req->user->name, 0, 1) }}
                                    </div>
                                @endif
                            @else
                            <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            @endif
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ auth()->user()->role === 'admin' ? $req->user->name : ($req->notes ?: 'Standard Payout') }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">ID: #{{ substr($req->id, 0, 8) }} • {{ auth()->user()->role === 'admin' ? $req->notes : $req->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <div class="text-right flex flex-col md:flex-row md:items-center gap-2 md:gap-6">
                            <div>
                                <p class="text-base font-bold text-slate-900">Rp {{ number_format($req->amount, 0, ',', '.') }}</p>
                                @if(auth()->user()->role === 'admin')
                                <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">{{ $req->created_at->format('M d, Y') }}</p>
                                @endif
                            </div>
                            <div class="flex items-center justify-end gap-2">
                                <span class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-widest font-bold 
                                    {{ $req->status === 'paid' || $req->status === 'approved' ? 'bg-lime-100 text-lime-700' : '' }}
                                    {{ $req->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $req->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                ">
                                    {{ $req->status }}
                                </span>
                                
                                @if(auth()->user()->role === 'admin' && $req->status === 'pending')
                                    <form action="{{ route('dashboard.payroll.process', [$req->id, 'approve']) }}" method="POST">
                                        @csrf
                                        <button class="h-8 w-8 bg-lime-100 text-lime-600 hover:bg-lime-400 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-check text-xs"></i></button>
                                    </form>
                                    <form action="{{ route('dashboard.payroll.process', [$req->id, 'reject']) }}" method="POST">
                                        @csrf
                                        <button class="h-8 w-8 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-slate-400 text-sm">No payout requests found.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
