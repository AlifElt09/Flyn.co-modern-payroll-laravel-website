<x-layout title="Overview - flyn.co">
    <div class="space-y-8 pb-12">
        @if(auth()->user()->role === 'admin')
            <!-- Admin Dashboard -->
            <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Admin Overview</h1>
                    <p class="text-sm font-medium text-slate-400 mt-1">{{ now()->format('l, F jS Y') }}</p>
                </div>
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <form action="{{ route('dashboard.budget.add') }}" method="POST" class="flex items-center gap-2 w-full">
                        @csrf
                        <input type="number" name="amount" placeholder="Add Budget..." class="h-12 w-full md:w-40 px-4 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-600 focus:outline-none shadow-sm" required>
                        <button type="submit" class="h-12 px-6 bg-lime-400 text-slate-900 rounded-xl text-sm font-bold hover:bg-lime-500 transition-all shadow-lg shadow-lime-400/20 whitespace-nowrap">Add Funds</button>
                    </form>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Company Money (Blue Card) -->
                <div class="bg-blue-600 rounded-3xl p-8 text-white shadow-xl shadow-blue-600/20 relative overflow-hidden group">
                    <div class="absolute -right-10 -top-10 h-40 w-40 bg-white/10 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <div class="h-12 w-12 bg-white/20 rounded-2xl flex items-center justify-center text-xl backdrop-blur-md">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <span class="px-3 py-1 bg-white/20 rounded-lg text-xs font-bold backdrop-blur-md">+{{ number_format($budget > 0 ? 2.5 : 0, 1) }}%</span>
                        </div>
                        <p class="text-sm font-medium text-blue-100 mb-1">Total Company Money</p>
                        <h2 class="text-3xl font-extrabold tracking-tight">Rp {{ number_format($budget/1000000, 1) }}M</h2>
                    </div>
                </div>

                <!-- Active Employees -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm relative overflow-hidden group hover:border-blue-100 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-12 w-12 bg-slate-50 rounded-2xl flex items-center justify-center text-xl text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <span class="px-3 py-1 bg-lime-100 text-lime-700 rounded-lg text-xs font-bold">+1.2%</span>
                    </div>
                    <p class="text-sm font-medium text-slate-400 mb-1">Active Partners</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ count($teamMembers) }}</h2>
                </div>

                <!-- Pending Requests -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm relative overflow-hidden group hover:border-blue-100 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-12 w-12 bg-slate-50 rounded-2xl flex items-center justify-center text-xl text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <span class="px-3 py-1 bg-red-100 text-red-600 rounded-lg text-xs font-bold">{{ $pendingLeave }} New</span>
                    </div>
                    <p class="text-sm font-medium text-slate-400 mb-1">Pending Actions</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ count($payrollRequests->where('status', 'pending')) + $pendingLeave }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
                <!-- Manage Payroll Requests -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Payroll Requests</h3>
                            <p class="text-xs text-slate-400 mt-1">Review and process team salaries.</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse($payrollRequests->where('status', 'pending')->take(5) as $request)
                            <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 bg-slate-50/50">
                                <div class="flex items-center gap-4">
                                    @if($request->user->avatar)
                                        <img src="{{ asset('storage/' . $request->user->avatar) }}" alt="{{ $request->user->name }}" class="h-10 w-10 rounded-xl object-cover shadow-sm">
                                    @else
                                        <div class="h-10 w-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold text-sm">
                                            {{ substr($request->user->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $request->user->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $request->notes }}</p>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <form action="{{ route('dashboard.payroll.process', [$request->id, 'approve']) }}" method="POST">
                                        @csrf
                                        <button class="h-8 w-8 bg-lime-100 text-lime-600 hover:bg-lime-400 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-check text-xs"></i></button>
                                    </form>
                                    <form action="{{ route('dashboard.payroll.process', [$request->id, 'reject']) }}" method="POST">
                                        @csrf
                                        <button class="h-8 w-8 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-slate-300">
                                    <i class="fa-solid fa-check-double"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-500">All caught up!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Manage Attendance/Leave Requests -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm flex flex-col">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Leave Requests</h3>
                            <p class="text-xs text-slate-400 mt-1">Manage team leaves and absences.</p>
                        </div>
                    </div>
                    <div class="space-y-4 flex-1">
                        @php
                            $pendingLeavesList = \App\Models\LeaveRequest::with('user')->whereHas('user', function($q) {
                                $q->where('team_id', auth()->user()->team_id);
                            })->where('status', 'pending')->latest()->take(5)->get();
                        @endphp
                        @forelse($pendingLeavesList as $leave)
                            <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 bg-slate-50/50">
                                <div class="flex items-center gap-4">
                                    @if($leave->user->avatar)
                                        <img src="{{ asset('storage/' . $leave->user->avatar) }}" alt="{{ $leave->user->name }}" class="h-10 w-10 rounded-xl object-cover shadow-sm">
                                    @else
                                        <div class="h-10 w-10 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center font-bold text-sm">
                                            <i class="fa-solid fa-calendar-day"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $leave->user->name }}</p>
                                        <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('M d') }}</p>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <form action="{{ route('dashboard.leave.process', [$leave->id, 'approve']) }}" method="POST">
                                        @csrf
                                        <button class="h-8 w-8 bg-lime-100 text-lime-600 hover:bg-lime-400 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-check text-xs"></i></button>
                                    </form>
                                    <form action="{{ route('dashboard.leave.process', [$leave->id, 'reject']) }}" method="POST">
                                        @csrf
                                        <button class="h-8 w-8 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-colors flex items-center justify-center"><i class="fa-solid fa-xmark text-xs"></i></button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-slate-300">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-500">No pending requests</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <!-- Recent Transactions Overview -->
            <div class="mt-8 bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Recent Capital Flow</h3>
                        <p class="text-xs text-slate-400 mt-1">Latest transactions across the company.</p>
                    </div>
                    <a href="{{ route('finance.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">Full Ledger</a>
                </div>
                <div class="space-y-3">
                    @forelse($transactions->take(4) as $transaction)
                        <div class="flex items-center justify-between p-4 rounded-2xl hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="h-10 w-10 rounded-xl flex items-center justify-center text-lg {{ $transaction->type === 'income' ? 'bg-lime-50 text-lime-600' : 'bg-red-50 text-red-500' }}">
                                    <i class="fa-solid {{ $transaction->type === 'income' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $transaction->description }}</p>
                                    <p class="text-xs text-slate-400">{{ $transaction->created_at->format('M d, Y • H:i A') }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold {{ $transaction->type === 'income' ? 'text-lime-600' : 'text-slate-900' }}">
                                {{ $transaction->type === 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400 text-sm font-medium">No recent transactions.</div>
                    @endforelse
                </div>
            </div>

        @else
            <!-- Employee / Client Dashboard -->
            <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Overview</h1>
                    <p class="text-sm font-medium text-slate-400 mt-1">Your personal activity and payroll.</p>
                </div>
            </header>

            <!-- Metrics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <!-- Upcoming Payout -->
                <div class="bg-blue-600 rounded-3xl p-8 text-white shadow-xl shadow-blue-600/20 relative overflow-hidden group">
                    <div class="absolute -right-10 -top-10 h-40 w-40 bg-white/10 rounded-full blur-2xl group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-6">
                            <div class="h-12 w-12 bg-white/20 rounded-2xl flex items-center justify-center text-xl backdrop-blur-md">
                                <i class="fa-solid fa-coins"></i>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-blue-100 mb-1">Next Expected Payout</p>
                        @php
                            $payrollDay = auth()->user()->team->payroll_date ?? 31;
                            // Ensure valid day for the month
                            $currentMonthDays = now()->daysInMonth;
                            $actualDay = min($payrollDay, $currentMonthDays);
                            if (now()->day > $actualDay) {
                                $nextMonthDays = now()->addMonth()->daysInMonth;
                                $actualNextDay = min($payrollDay, $nextMonthDays);
                                $nextPayout = now()->addMonth()->setDay($actualNextDay);
                            } else {
                                $nextPayout = now()->setDay($actualDay);
                            }
                        @endphp
                        <h2 class="text-3xl font-extrabold tracking-tight">{{ $nextPayout->format('d M, Y') }}</h2>
                    </div>
                </div>

                <!-- Company Budget -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm relative overflow-hidden group hover:border-blue-100 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-12 w-12 bg-slate-50 rounded-2xl flex items-center justify-center text-xl text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <span class="px-3 py-1 bg-lime-100 text-lime-700 rounded-lg text-xs font-bold">Funded</span>
                    </div>
                    <p class="text-sm font-medium text-slate-400 mb-1">Current Company Budget</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">Rp {{ number_format(auth()->user()->team->budget / 1000000, 1) }}M</h2>
                </div>

                <!-- Live Clock Status -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm relative overflow-hidden group hover:border-blue-100 transition-colors">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-12 w-12 bg-slate-50 rounded-2xl flex items-center justify-center text-xl text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        @if($todayAttendance)
                        <span class="px-3 py-1 bg-lime-100 text-lime-700 rounded-lg text-xs font-bold">Online</span>
                        @else
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">Offline</span>
                        @endif
                    </div>
                    <p class="text-sm font-medium text-slate-400 mb-1">Live Local Time</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 font-mono" id="liveClockCard">{{ now()->format('H:i A') }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-4">
                <!-- Left Column -->
                <div class="space-y-8">
                    <!-- Attendance Control -->
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm relative overflow-hidden group">
                        <div class="absolute -right-8 -top-8 h-32 w-32 bg-lime-50 rounded-full blur-3xl opacity-50 group-hover:scale-150 transition-transform"></div>
                        
                        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Attendance Center</h3>
                                <p class="text-xs text-slate-400 mt-1">Track your daily work hours.</p>
                            </div>
                            <div class="flex items-center gap-4 text-xs font-bold text-slate-400 bg-slate-50 px-4 py-2 rounded-full border border-slate-100 self-start md:self-auto">
                                <span class="flex items-center gap-2">
                                    <div class="h-2 w-2 rounded-full {{ $todayAttendance ? 'bg-lime-500 shadow-[0_0_8px_#84cc16]' : 'bg-slate-300' }}"></div>
                                    {{ $todayAttendance ? 'Clocked In' : 'Not Clocked In' }}
                                </span>
                                <span class="text-slate-300">|</span>
                                <span id="liveClock" class="font-mono">{{ now()->format('H:i A') }}</span>
                            </div>
                        </div>

                        <div class="relative z-10 flex flex-col p-6 bg-slate-50/50 border border-slate-100 rounded-2xl gap-6">
                            <div class="flex items-center gap-6">
                                <div class="h-16 w-16 shrink-0 bg-white border border-slate-100 rounded-2xl flex items-center justify-center text-2xl shadow-sm">
                                    <i class="fa-solid fa-clock {{ $todayAttendance ? 'text-lime-500' : 'text-slate-300' }}"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Current Status</p>
                                    <p class="text-xl font-bold text-slate-900 mt-1">{{ $todayAttendance ? 'Clocked In' : 'Not Clocked In' }}</p>
                                </div>
                            </div>
                            <div class="w-full mt-2">
                                @if(!$todayAttendance)
                                    <form action="{{ route('dashboard.clock-in') }}" method="POST" class="flex flex-col sm:flex-row gap-3 w-full">
                                        @csrf
                                        <input type="date" name="attendance_date" value="{{ date('Y-m-d') }}" class="h-12 w-full px-4 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-600 focus:outline-none shadow-sm" required>
                                        <button type="submit" class="h-12 px-8 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 whitespace-nowrap w-full">Clock In</button>
                                    </form>
                                @elseif(!$todayAttendance->clock_out)
                                    <form action="{{ route('dashboard.clock-out') }}" method="POST" class="flex flex-col sm:flex-row gap-3 w-full">
                                        @csrf
                                        <input type="date" name="attendance_date" value="{{ $todayAttendance->date }}" class="h-12 w-full px-4 bg-white border border-slate-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-red-500 focus:outline-none shadow-sm" required>
                                        <button type="submit" class="h-12 px-8 bg-white border border-slate-200 text-slate-900 rounded-xl text-sm font-bold hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all shadow-sm whitespace-nowrap w-full">Clock Out</button>
                                    </form>
                                @else
                                    <div class="h-12 px-8 w-full flex items-center justify-center gap-3 text-lime-600 text-sm font-bold bg-lime-50 rounded-xl border border-lime-100">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Completed
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Team Availability -->
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-slate-900">Team Status</h3>
                            <a href="{{ route('team.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">View All</a>
                        </div>
                        <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
                            @foreach($teamMembers->take(6) as $member)
                                <div class="flex flex-col items-center gap-2 min-w-[70px]">
                                    <div class="relative">
                                        @if($member->avatar)
                                            <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" class="h-14 w-14 rounded-2xl object-cover shadow-sm border border-slate-100">
                                        @else
                                            <div class="h-14 w-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg font-bold border border-blue-100">
                                                {{ substr($member->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="absolute -bottom-1 -right-1 h-4 w-4 bg-lime-500 border-2 border-white rounded-full"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-600 truncate w-full text-center">{{ explode(' ', $member->name)[0] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Request Payout Form -->
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm" x-data="{ openPayroll: false }">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-slate-900">Request Payout</h3>
                        </div>
                        <p class="text-sm text-slate-400 mb-6 leading-relaxed">Request your capital disbursement for work performed or reimbursements.</p>
                        <button @click="openPayroll = true" class="h-12 w-full bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-plus text-xs"></i> New Request
                        </button>

                        <!-- Payroll Request Modal (User) -->
                        <div x-show="openPayroll" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
                             style="display: none;">
                            <div @click.away="openPayroll = false" class="bg-white rounded-[2.5rem] w-full max-w-lg shadow-2xl border border-slate-100 overflow-hidden">
                                <div class="px-10 pt-10 pb-6 flex items-center justify-between">
                                    <h3 class="text-2xl font-bold text-slate-900">New Payout Request</h3>
                                    <button @click="openPayroll = false" class="h-10 w-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:text-slate-900 transition-colors">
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
                                        <button type="button" @click="openPayroll = false" class="flex-1 h-14 bg-slate-50 text-slate-500 rounded-2xl text-sm font-bold hover:bg-slate-100 transition-all">Cancel</button>
                                        <button type="submit" class="h-14 flex-[2] bg-blue-600 text-white rounded-2xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">Submit Request</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Payroll Status -->
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-slate-900">Payroll History</h3>
                            <span class="px-3 py-1 bg-slate-50 text-slate-500 rounded-lg text-xs font-bold border border-slate-100">{{ $payrollRequests->where('user_id', auth()->id())->count() }} Total</span>
                        </div>
                        <div class="space-y-4">
                            @forelse($payrollRequests->where('user_id', auth()->id())->take(3) as $request)
                                <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 bg-slate-50/50 hover:border-blue-100 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 bg-white rounded-xl flex items-center justify-center text-slate-400 shadow-sm">
                                            <i class="fa-solid fa-file-invoice"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ $request->notes ?: 'Standard Payout' }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">Rp {{ number_format($request->amount, 0, ',', '.') }} &bull; {{ $request->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-widest font-bold
                                        {{ $request->status === 'approved' ? 'bg-lime-100 text-lime-700 border border-lime-200' : '' }}
                                        {{ $request->status === 'pending' ? 'bg-amber-100 text-amber-700 border border-amber-200' : '' }}
                                        {{ $request->status === 'rejected' ? 'bg-red-100 text-red-700 border border-red-200' : '' }}
                                    ">
                                        {{ $request->status }}
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <p class="text-sm text-slate-400">No payroll requests yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Leave Status -->
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-bold text-slate-900">Leave Applications</h3>
                            <a href="{{ route('leave.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">New</a>
                        </div>
                        <div class="space-y-4">
                            @php
                                $myLeaves = \App\Models\LeaveRequest::where('user_id', auth()->id())->latest()->take(3)->get();
                            @endphp
                            @forelse($myLeaves as $leave)
                                <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 bg-slate-50/50 hover:border-blue-100 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 bg-white rounded-xl flex items-center justify-center text-slate-400 shadow-sm">
                                            <i class="fa-solid fa-umbrella-beach"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ $leave->reason }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('M d') }}</p>
                                        </div>
                                    </div>
                                    <div class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-widest font-bold
                                        {{ $leave->status === 'approved' ? 'bg-lime-100 text-lime-700 border border-lime-200' : '' }}
                                        {{ $leave->status === 'pending' ? 'bg-amber-100 text-amber-700 border border-amber-200' : '' }}
                                        {{ $leave->status === 'rejected' ? 'bg-red-100 text-red-700 border border-red-200' : '' }}
                                    ">
                                        {{ $leave->status }}
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <p class="text-sm text-slate-400">No leave applications yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Live Clock Functionality
            function updateClock() {
                const now = new Date();
                let hours = now.getHours();
                const ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12;
                hours = hours ? hours : 12; // the hour '0' should be '12'
                const minutes = now.getMinutes().toString().padStart(2, '0');
                const timeString = `${hours}:${minutes} ${ampm}`;
                
                const clockElement = document.getElementById('liveClock');
                if (clockElement) clockElement.textContent = timeString;
                
                const cardClockElement = document.getElementById('liveClockCard');
                if (cardClockElement) cardClockElement.textContent = timeString;
            }
            setInterval(updateClock, 1000);
            updateClock();
        });
    </script>
</x-layout>
