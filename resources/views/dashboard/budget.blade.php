<x-layout title="Budget Management - flyn.co">
    <div class="space-y-8 pb-12">
        <main class="flex-1 flex flex-col min-w-0 transition-all duration-500">
            <!-- Header -->
            <div class="sticky top-0 z-40 backdrop-blur-2xl bg-white/60 border-b border-slate-200/40" x-data="{ open: false }">
                <header class="h-20 flex items-center justify-between px-8 lg:px-12">
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight font-montserrat">
                        Budgeting
                    </h1>
                    <button @click="open = true" class="h-12 px-8 rounded-full bg-lime-400 text-slate-900 font-black text-sm shadow-xl shadow-lime-400/20 hover:bg-lime-500 transition-all font-montserrat uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-plus text-xs"></i> Add Funds
                    </button>
                </header>

                <!-- Add Funds Modal -->
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md"
                     style="display: none;">
                    <div @click.away="open = false" class="bg-white rounded-[3rem] w-full max-w-md shadow-2xl border border-white/20 overflow-hidden relative">
                        <div class="absolute -top-24 -right-24 h-48 w-48 bg-lime-400/20 rounded-full blur-3xl"></div>
                        
                        <div class="relative z-10 p-10">
                            <div class="flex items-center justify-between mb-8">
                                <h3 class="text-3xl font-black text-slate-900 font-montserrat tracking-tight">Capital Injection</h3>
                                <button @click="open = false" class="h-10 w-10 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-900 transition-colors">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            
                            <form action="{{ route('dashboard.budget.add') }}" method="POST" class="space-y-8">
                                @csrf
                                <div>
                                    <label class="text-[10px] font-black text-slate-400 mb-3 block uppercase tracking-[0.3em] font-montserrat">Injection Amount ($)</label>
                                    <div class="relative">
                                        <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-2xl text-slate-300 font-montserrat">$</span>
                                        <input type="number" name="amount" placeholder="10000" class="h-20 w-full pl-12 pr-6 bg-slate-50 border-2 border-slate-100 rounded-[2rem] text-3xl font-black text-slate-900 focus:border-lime-400 focus:ring-0 focus:outline-none transition-all font-montserrat" required>
                                    </div>
                                    <p class="mt-4 text-xs font-medium text-slate-400 leading-relaxed">
                                        Funds will be available immediately for payroll disbursement across your partner network.
                                    </p>
                                </div>
                                
                                <div class="flex gap-4">
                                    <button type="button" @click="open = false" class="flex-1 h-16 bg-slate-50 text-slate-500 rounded-full text-sm font-black uppercase tracking-widest hover:bg-slate-100 transition-all font-montserrat">Abort</button>
                                    <button type="submit" class="flex-[2] h-16 bg-slate-900 text-white rounded-full text-sm font-black uppercase tracking-widest hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/20 font-montserrat">Confirm</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex-1 p-8 lg:p-12 relative z-10">
                <div class="max-w-[1400px] mx-auto space-y-12">
                    <!-- Balance Overview -->
                    <div class="relative overflow-hidden rounded-[3rem] bg-slate-900 p-12 text-white shadow-2xl">
                        <div class="absolute -top-24 -right-24 h-96 w-96 bg-blue-600/20 rounded-full blur-[100px]"></div>
                        <div class="relative z-10 grid md:grid-cols-2 gap-12 items-center">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.4em] mb-4 font-montserrat">Available Balance</p>
                                <h2 class="text-7xl font-bold tracking-tighter font-montserrat">${{ number_format($budget, 2) }}</h2>
                                <p class="mt-8 text-sm text-slate-400 font-medium max-w-sm leading-relaxed">
                                    Your budget is automatically allocated to pending payroll requests. Keep a buffer of at least 15% for unexpected bonuses.
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-[2rem]">
                                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 font-montserrat">Spent (MTD)</p>
                                    <p class="text-2xl font-bold font-montserrat text-white">$42,500</p>
                                </div>
                                <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-8 rounded-[2rem]">
                                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 font-montserrat">Allocated</p>
                                    <p class="text-2xl font-bold font-montserrat text-blue-400">$18,200</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transaction History -->
                    <div class="space-y-8">
                        <h3 class="text-2xl font-black text-slate-900 font-montserrat tracking-tight">Transaction History</h3>
                        <div class="space-y-4">
                            @forelse($transactions as $tx)
                                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-xl transition-all">
                                    <div class="flex items-center gap-6">
                                        <div class="h-14 w-14 rounded-2xl {{ $tx->type === 'deposit' ? 'bg-lime-100 text-lime-600' : 'bg-blue-50 text-blue-600' }} flex items-center justify-center transition-transform group-hover:scale-110 shadow-sm">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $tx->type === 'deposit' ? 'M12 4v16m8-8H4' : 'M20 12H4l4-4M4 12l4 4' }}"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-lg font-semibold text-slate-900 font-montserrat">{{ $tx->description }}</p>
                                            <p class="text-xs font-medium text-slate-400 mt-1">{{ $tx->created_at->format('d M, Y • H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xl font-bold font-montserrat {{ $tx->type === 'deposit' ? 'text-lime-600' : 'text-slate-900' }}">
                                            {{ $tx->type === 'deposit' ? '+' : '-' }}${{ number_format($tx->amount, 2) }}
                                        </p>
                                        <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest mt-1">Settled</p>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white rounded-[2.5rem] p-20 text-center border border-dashed border-slate-200">
                                    <p class="text-slate-400 font-bold">No transactions logged yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layout>
