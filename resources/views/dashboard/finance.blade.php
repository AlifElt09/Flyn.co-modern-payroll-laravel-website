<x-layout title="Finance - flyn.co">
    <div class="space-y-8 pb-12">
        @if(auth()->user()->role === 'admin')
            <header class="flex flex-col md:flex-row md:items-end justify-between gap-4" x-data="{ open: false }">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Finance Ledger</h1>
                    <p class="text-sm font-medium text-slate-400 mt-1">Company budget and expense tracking.</p>
                </div>
                <button @click="open = true" class="h-12 px-8 bg-lime-400 text-slate-900 rounded-2xl text-sm font-bold hover:bg-lime-500 transition-all shadow-lg shadow-lime-400/20 flex items-center gap-2">
                    <i class="fa-solid fa-plus text-xs"></i> Add Funds
                </button>

                <!-- Add Funds Modal -->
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
                            <h3 class="text-2xl font-bold text-slate-900">Add Company Funds</h3>
                            <button @click="open = false" class="h-10 w-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:text-slate-900 transition-colors">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        
                        <form action="{{ route('dashboard.budget.add') }}" method="POST" class="px-10 pb-10 space-y-6">
                            @csrf
                            <div>
                                <label class="text-xs font-bold text-slate-500 mb-2 block uppercase tracking-widest">Amount (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                                    <input type="number" name="amount" placeholder="10.000.000" class="h-14 w-full pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-2xl text-lg font-bold focus:ring-2 focus:ring-blue-600 focus:outline-none transition-all" required>
                                </div>
                            </div>
                            <div class="pt-4 flex gap-3">
                                <button type="button" @click="open = false" class="flex-1 h-14 bg-slate-50 text-slate-500 rounded-2xl text-sm font-bold hover:bg-slate-100 transition-all">Cancel</button>
                                <button type="submit" class="flex-[2] h-14 bg-lime-400 text-slate-900 rounded-2xl text-sm font-bold hover:bg-lime-500 transition-all shadow-lg shadow-lime-400/20">
                                    Inject Capital
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- System Budget -->
                <div class="bg-blue-600 rounded-3xl p-8 text-white shadow-xl shadow-blue-600/20 relative overflow-hidden group">
                    <div class="absolute -right-10 -top-10 h-40 w-40 bg-white/10 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <div class="h-12 w-12 bg-white/20 rounded-2xl flex items-center justify-center text-xl backdrop-blur-md">
                                <i class="fa-solid fa-vault"></i>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-blue-100 mb-1">System Budget</p>
                        <h3 class="text-3xl font-extrabold tracking-tight">Rp {{ number_format($budget/1000000, 1) }}M</h3>
                    </div>
                </div>
                
                <!-- Cycles & Stats -->
                <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-12 w-12 bg-lime-50 rounded-2xl flex items-center justify-center text-xl text-lime-600">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-slate-400 mb-1">Total Partners</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ count($team->users) }}</h3>
                </div>

                <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-12 w-12 bg-slate-50 rounded-2xl flex items-center justify-center text-xl text-slate-400">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-slate-400 mb-1">Payroll Cycle Date</p>
                    <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">Day {{ $team->payroll_date }}</h3>
                </div>
            </div>

            <!-- Transactions & Settings -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
                <div class="lg:col-span-2 bg-white border border-slate-100 rounded-3xl shadow-sm">
                    <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-slate-900">Transaction History</h3>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @forelse($transactions as $transaction)
                            <div class="px-8 py-6 flex items-center justify-between hover:bg-slate-50/50 transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $transaction->description }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5">{{ $transaction->created_at->format('M d, Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-base font-bold {{ $transaction->type === 'expense' ? 'text-red-500' : 'text-lime-600' }}">
                                        {{ $transaction->type === 'expense' ? '-' : '+' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">{{ $transaction->type }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="p-12 text-center text-slate-400 text-sm">No transaction records found.</div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm h-fit">
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Payout Settings</h3>
                    <form action="{{ route('finance.payroll-date') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-xs font-bold text-slate-500 mb-2 block">Payout Day (1-31)</label>
                            <input type="number" name="payroll_date" value="{{ $team->payroll_date }}" min="1" max="31" class="h-12 w-full bg-slate-50 border border-slate-200 rounded-xl px-4 text-sm font-bold text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 outline-none">
                        </div>
                        <button type="submit" class="h-12 w-full bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">Save Changes</button>
                    </form>
                </div>
            </div>
        @else
            <div class="text-center py-20">
                <div class="h-20 w-20 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center text-3xl mx-auto mb-6">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Access Restricted</h2>
                <p class="text-slate-500">Only team administrators can view the financial ledger.</p>
            </div>
        @endif
    </div>
</x-layout>
