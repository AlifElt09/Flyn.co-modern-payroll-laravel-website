<x-layout title="Attendance Logs - flyn.co">
    <div class="space-y-8 pb-12">
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Attendance Logs</h1>
                <p class="text-sm font-medium text-slate-400 mt-1">Your personal activity synchronisation stream.</p>
            </div>
        </header>

        <!-- Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-600 p-8 rounded-3xl shadow-xl shadow-blue-600/20 text-white relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 h-32 w-32 bg-white/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <div class="h-12 w-12 bg-white/20 rounded-2xl flex items-center justify-center text-xl backdrop-blur-md mb-6">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <p class="text-sm font-medium text-blue-100 mb-1">Total Sessions</p>
                    <h3 class="text-3xl font-extrabold tracking-tight">{{ count($attendances) }}</h3>
                </div>
            </div>
            <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm">
                <div class="h-12 w-12 bg-lime-50 rounded-2xl flex items-center justify-center text-xl text-lime-600 mb-6">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <p class="text-sm font-medium text-slate-400 mb-1">Active Status</p>
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $attendances->firstWhere('clock_out', null) ? 'Active' : 'Offline' }}</h3>
            </div>
            <div class="bg-white border border-slate-100 p-8 rounded-3xl shadow-sm">
                <div class="h-12 w-12 bg-slate-50 rounded-2xl flex items-center justify-center text-xl text-slate-400 mb-6">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <p class="text-sm font-medium text-slate-400 mb-1">On-Time Rate</p>
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">98.5%</h3>
            </div>
        </div>

        <!-- Main List -->
        <div class="bg-white border border-slate-100 rounded-3xl shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Recent Records</h3>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($attendances as $attendance)
                    <div class="px-8 py-6 flex items-center justify-between hover:bg-slate-50/50 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($attendance->date)->format('l, M d Y') }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">Record #{{ $attendance->id }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-8 text-right">
                            <div class="flex gap-6 text-left">
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Clock In</p>
                                    <p class="text-sm font-bold text-slate-900">{{ $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('H:i A') : '--:--' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Clock Out</p>
                                    <p class="text-sm font-bold text-slate-900">{{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i A') : '--:--' }}</p>
                                </div>
                            </div>
                            <div class="px-3 py-1 rounded-lg text-xs font-bold {{ $attendance->status === 'present' ? 'bg-lime-100 text-lime-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($attendance->status) }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-slate-400 text-sm">No attendance records found.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
