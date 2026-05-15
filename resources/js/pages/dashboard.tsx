import { Head } from '@inertiajs/react';
import { dashboard } from '@/routes';
import {
    Users,
    Banknote,
    Calendar,
    ArrowUpRight,
    ArrowDownRight,
    Wallet,
    FileText,
    Clock,
    CheckCircle2,
    TrendingUp,
    MoreVertical
} from 'lucide-react';

export default function Dashboard() {
    return (
        <>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6 bg-slate-50/50 dark:bg-slate-900/20 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]">

                {/* Header Section */}
                <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 className="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">Welcome back, Sarah 👋</h2>
                        <p className="font-mono text-sm font-bold text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-tight">Here's what's happening with your payroll today.</p>
                    </div>
                    <div className="flex items-center gap-3">
                        <button className="inline-flex items-center justify-center rounded-xl border-2 border-slate-900 bg-white px-4 py-2 text-sm font-bold text-slate-900 shadow-[2px_2px_0_0_#0f172a] transition-all hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                            <FileText className="mr-2 h-4 w-4" />
                            Reports
                        </button>
                        <button className="inline-flex items-center justify-center rounded-xl border-2 border-slate-900 bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-[2px_2px_0_0_#0f172a] transition-all hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none hover:bg-blue-700 dark:border-slate-700 dark:shadow-[2px_2px_0_0_#334155]">
                            <Banknote className="mr-2 h-4 w-4" />
                            Run Payroll
                        </button>
                    </div>
                </div>

                {/* Quick Stats */}
                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    {/* Stat Card 1 */}
                    <div className="flex flex-col justify-between rounded-xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0_0_#0f172a] transition-all hover:-translate-y-1 hover:shadow-[6px_6px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-900 dark:shadow-[4px_4px_0_0_#334155]">
                        <div className="flex items-center justify-between">
                            <p className="font-mono text-sm font-bold text-slate-500 uppercase tracking-tight dark:text-slate-400">Next Payroll Run</p>
                            <div className="flex h-10 w-10 items-center justify-center rounded-lg border-2 border-slate-900 bg-lime-400 text-slate-900 shadow-[2px_2px_0_0_#0f172a] dark:border-slate-700 dark:bg-lime-900/30 dark:text-lime-400 dark:shadow-[2px_2px_0_0_#334155]">
                                <Calendar className="h-5 w-5" />
                            </div>
                        </div>
                        <div className="mt-4">
                            <h3 className="text-3xl font-extrabold text-slate-900 dark:text-white">Oct 24</h3>
                            <p className="mt-2 inline-flex items-center rounded border-2 border-slate-900 bg-lime-400 px-2 py-0.5 text-xs font-bold text-slate-900 shadow-[1px_1px_0_0_#0f172a] dark:border-slate-700 dark:bg-lime-900/30 dark:text-lime-400 dark:shadow-[1px_1px_0_0_#334155]">
                                <Clock className="mr-1 h-3 w-3" />
                                3 days remaining
                            </p>
                        </div>
                    </div>

                    {/* Stat Card 2 */}
                    <div className="flex flex-col justify-between rounded-xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0_0_#0f172a] transition-all hover:-translate-y-1 hover:shadow-[6px_6px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-900 dark:shadow-[4px_4px_0_0_#334155]">
                        <div className="flex items-center justify-between">
                            <p className="font-mono text-sm font-bold text-slate-500 uppercase tracking-tight dark:text-slate-400">Total Employees</p>
                            <div className="flex h-10 w-10 items-center justify-center rounded-lg border-2 border-slate-900 bg-blue-400 text-slate-900 shadow-[2px_2px_0_0_#0f172a] dark:border-slate-700 dark:bg-blue-900/30 dark:text-blue-400 dark:shadow-[2px_2px_0_0_#334155]">
                                <Users className="h-5 w-5" />
                            </div>
                        </div>
                        <div className="mt-4">
                            <h3 className="text-3xl font-extrabold text-slate-900 dark:text-white">42</h3>
                            <p className="mt-2 inline-flex items-center rounded border-2 border-slate-900 bg-blue-400 px-2 py-0.5 text-xs font-bold text-slate-900 shadow-[1px_1px_0_0_#0f172a] dark:border-slate-700 dark:bg-blue-900/30 dark:text-blue-400 dark:shadow-[1px_1px_0_0_#334155]">
                                <ArrowUpRight className="mr-1 h-3 w-3" />
                                +2 this month
                            </p>
                        </div>
                    </div>

                    {/* Stat Card 3 */}
                    <div className="flex flex-col justify-between rounded-xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0_0_#0f172a] transition-all hover:-translate-y-1 hover:shadow-[6px_6px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-900 dark:shadow-[4px_4px_0_0_#334155]">
                        <div className="flex items-center justify-between">
                            <p className="font-mono text-sm font-bold text-slate-500 uppercase tracking-tight dark:text-slate-400">Estimated Total</p>
                            <div className="flex h-10 w-10 items-center justify-center rounded-lg border-2 border-slate-900 bg-slate-100 text-slate-900 shadow-[2px_2px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:shadow-[2px_2px_0_0_#334155]">
                                <Banknote className="h-5 w-5" />
                            </div>
                        </div>
                        <div className="mt-4">
                            <h3 className="text-3xl font-extrabold text-slate-900 dark:text-white">$124,500</h3>
                            <p className="mt-2 inline-flex items-center rounded border-2 border-slate-900 bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600 shadow-[1px_1px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400 dark:shadow-[1px_1px_0_0_#334155]">
                                Based on previous run
                            </p>
                        </div>
                    </div>

                    {/* Stat Card 4 */}
                    <div className="flex flex-col justify-between rounded-xl border-2 border-slate-900 bg-white p-5 shadow-[4px_4px_0_0_#0f172a] transition-all hover:-translate-y-1 hover:shadow-[6px_6px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-900 dark:shadow-[4px_4px_0_0_#334155]">
                        <div className="flex items-center justify-between">
                            <p className="font-mono text-sm font-bold text-slate-500 uppercase tracking-tight dark:text-slate-400">Company Balance</p>
                            <div className="flex h-10 w-10 items-center justify-center rounded-lg border-2 border-slate-900 bg-lime-400 text-slate-900 shadow-[2px_2px_0_0_#0f172a] dark:border-slate-700 dark:bg-lime-900/30 dark:text-lime-400 dark:shadow-[2px_2px_0_0_#334155]">
                                <Wallet className="h-5 w-5" />
                            </div>
                        </div>
                        <div className="mt-4">
                            <h3 className="text-3xl font-extrabold text-slate-900 dark:text-white">$342,000</h3>
                            <p className="mt-2 inline-flex items-center rounded border-2 border-slate-900 bg-lime-400 px-2 py-0.5 text-xs font-bold text-slate-900 shadow-[1px_1px_0_0_#0f172a] dark:border-slate-700 dark:bg-lime-900/30 dark:text-lime-400 dark:shadow-[1px_1px_0_0_#334155]">
                                <CheckCircle2 className="mr-1 h-3 w-3" />
                                Sufficient for payroll
                            </p>
                        </div>
                    </div>
                </div>

                <div className="grid gap-6 md:grid-cols-3">
                    {/* Main Chart / Graph Area */}
                    <div className="md:col-span-2 flex flex-col rounded-xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-900 dark:shadow-[4px_4px_0_0_#334155]">
                        <div className="flex items-center justify-between mb-6">
                            <div>
                                <h3 className="text-xl font-bold text-slate-900 dark:text-white">Payroll History</h3>
                                <p className="font-mono text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-tight">Total payroll expenses over the last 6 months</p>
                            </div>
                            <button className="rounded-lg border-2 border-slate-900 bg-white p-1 text-slate-900 shadow-[2px_2px_0_0_#0f172a] transition-all hover:translate-y-[1px] hover:translate-x-[1px] hover:shadow-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                                <MoreVertical className="h-5 w-5" />
                            </button>
                        </div>

                        <div className="relative flex-1 min-h-[250px] w-full flex items-end justify-between gap-2 px-2 pb-6">
                            {/* Decorative Chart */}
                            {/* Grid lines */}
                            <div className="absolute inset-0 flex flex-col justify-between pb-6">
                                {[1, 2, 3, 4, 5].map((i) => (
                                    <div key={i} className="w-full border-b-2 border-dashed border-slate-200 dark:border-slate-700"></div>
                                ))}
                            </div>

                            {/* Bars */}
                            {[
                                { month: 'May', value: 65, color: 'bg-slate-100 dark:bg-slate-800' },
                                { month: 'Jun', value: 70, color: 'bg-slate-100 dark:bg-slate-800' },
                                { month: 'Jul', value: 68, color: 'bg-slate-100 dark:bg-slate-800' },
                                { month: 'Aug', value: 85, color: 'bg-blue-400 dark:bg-blue-600' },
                                { month: 'Sep', value: 90, color: 'bg-lime-400 dark:bg-lime-600' },
                                { month: 'Oct', value: 100, color: 'bg-slate-900 dark:bg-slate-700' }
                            ].map((item, i) => (
                                <div key={i} className="relative flex flex-col items-center flex-1 z-10 group">
                                    <div className={`w-full max-w-[48px] rounded-t-lg border-2 border-b-0 border-slate-900 ${item.color} transition-all duration-300 group-hover:-translate-y-2 group-hover:shadow-[4px_4px_0_0_#0f172a] dark:border-slate-600 dark:group-hover:shadow-[4px_4px_0_0_#334155]`} style={{ height: `${item.value}%` }}>
                                        {/* Tooltip */}
                                        <div className="opacity-0 group-hover:opacity-100 absolute -top-12 left-1/2 -translate-x-1/2 rounded border-2 border-slate-900 bg-white py-1 px-2 text-xs font-bold text-slate-900 shadow-[2px_2px_0_0_#0f172a] pointer-events-none transition-all whitespace-nowrap z-20 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                                            ${(124500 * (item.value / 100)).toLocaleString(undefined, { maximumFractionDigits: 0 })}
                                        </div>
                                    </div>
                                    <span className="absolute -bottom-6 font-mono text-xs font-bold text-slate-600 dark:text-slate-400">{item.month}</span>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Pending Approvals / Actions */}
                    <div className="flex flex-col rounded-xl border-2 border-slate-900 bg-white p-6 shadow-[4px_4px_0_0_#0f172a] dark:border-slate-700 dark:bg-slate-900 dark:shadow-[4px_4px_0_0_#334155]">
                        <div className="flex items-center justify-between mb-6 border-b-2 border-slate-900 pb-4 dark:border-slate-700">
                            <h3 className="text-xl font-bold text-slate-900 dark:text-white">Action Needed</h3>
                            <span className="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-slate-900 bg-amber-400 text-sm font-bold text-slate-900 shadow-[2px_2px_0_0_#0f172a] dark:border-slate-700 dark:shadow-[2px_2px_0_0_#334155]">
                                3
                            </span>
                        </div>

                        <div className="flex flex-col gap-4">
                            <div className="group flex items-start gap-4 rounded-xl border-2 border-transparent p-3 transition-all hover:border-slate-900 hover:bg-slate-50 hover:shadow-[4px_4px_0_0_#0f172a] cursor-pointer dark:hover:border-slate-600 dark:hover:bg-slate-800/50 dark:hover:shadow-[4px_4px_0_0_#334155]">
                                <div className="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-white text-slate-900 shadow-[2px_2px_0_0_#0f172a] transition-all group-hover:translate-x-[1px] group-hover:translate-y-[1px] group-hover:bg-blue-400 group-hover:shadow-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                                    <Users className="h-5 w-5" />
                                </div>
                                <div>
                                    <p className="text-base font-bold text-slate-900 dark:text-white">Approve New Hires</p>
                                    <p className="font-mono text-xs font-bold text-slate-500 mt-1 dark:text-slate-400">2 employees waiting to be added</p>
                                </div>
                            </div>

                            <div className="group flex items-start gap-4 rounded-xl border-2 border-transparent p-3 transition-all hover:border-slate-900 hover:bg-slate-50 hover:shadow-[4px_4px_0_0_#0f172a] cursor-pointer dark:hover:border-slate-600 dark:hover:bg-slate-800/50 dark:hover:shadow-[4px_4px_0_0_#334155]">
                                <div className="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-white text-slate-900 shadow-[2px_2px_0_0_#0f172a] transition-all group-hover:translate-x-[1px] group-hover:translate-y-[1px] group-hover:bg-lime-400 group-hover:shadow-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                                    <TrendingUp className="h-5 w-5" />
                                </div>
                                <div>
                                    <p className="text-base font-bold text-slate-900 dark:text-white">Expense Reports</p>
                                    <p className="font-mono text-xs font-bold text-slate-500 mt-1 dark:text-slate-400">4 expense reports need approval</p>
                                </div>
                            </div>

                            <div className="group flex items-start gap-4 rounded-xl border-2 border-transparent p-3 transition-all hover:border-slate-900 hover:bg-slate-50 hover:shadow-[4px_4px_0_0_#0f172a] cursor-pointer dark:hover:border-slate-600 dark:hover:bg-slate-800/50 dark:hover:shadow-[4px_4px_0_0_#334155]">
                                <div className="mt-0.5 flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border-2 border-slate-900 bg-white text-slate-900 shadow-[2px_2px_0_0_#0f172a] transition-all group-hover:translate-x-[1px] group-hover:translate-y-[1px] group-hover:bg-slate-200 group-hover:shadow-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                                    <Banknote className="h-5 w-5" />
                                </div>
                                <div>
                                    <p className="text-base font-bold text-slate-900 dark:text-white">Review Tax Forms</p>
                                    <p className="font-mono text-xs font-bold text-slate-500 mt-1 dark:text-slate-400">Q3 filings need your signature</p>
                                </div>
                            </div>
                        </div>

                        <button className="mt-auto pt-4 rounded-lg border-2 border-slate-900 bg-white px-4 py-2 text-sm font-bold text-slate-900 shadow-[2px_2px_0_0_#0f172a] transition-all hover:translate-y-[2px] hover:translate-x-[2px] hover:shadow-none w-full text-center dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                            View All Tasks
                        </button>
                    </div>
                </div>

                {/* Recent Activity Table */}
                <div className="rounded-xl border-2 border-slate-900 bg-white shadow-[4px_4px_0_0_#0f172a] overflow-hidden dark:border-slate-700 dark:bg-slate-900 dark:shadow-[4px_4px_0_0_#334155]">
                    <div className="border-b-2 border-slate-900 p-6 flex justify-between items-center bg-slate-50 dark:border-slate-700 dark:bg-slate-800/50">
                        <div>
                            <h3 className="text-xl font-bold text-slate-900 dark:text-white">Recent Payouts</h3>
                            <p className="font-mono text-xs font-bold text-slate-500 mt-1 uppercase tracking-tight dark:text-slate-400">Latest transactions from your payroll account.</p>
                        </div>
                        <button className="rounded-lg border-2 border-slate-900 bg-white px-3 py-1.5 text-sm font-bold text-slate-900 shadow-[2px_2px_0_0_#0f172a] transition-all hover:translate-y-[1px] hover:translate-x-[1px] hover:shadow-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:shadow-[2px_2px_0_0_#334155]">
                            View Details
                        </button>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="border-b-2 border-slate-900 bg-slate-50/50 dark:border-slate-700 dark:bg-slate-800/30">
                                <tr>
                                    <th className="px-6 py-4 font-mono text-xs font-bold text-slate-500 uppercase tracking-tight dark:text-slate-400">Description</th>
                                    <th className="px-6 py-4 font-mono text-xs font-bold text-slate-500 uppercase tracking-tight dark:text-slate-400">Date</th>
                                    <th className="px-6 py-4 font-mono text-xs font-bold text-slate-500 uppercase tracking-tight dark:text-slate-400">Status</th>
                                    <th className="px-6 py-4 font-mono text-xs font-bold text-slate-500 uppercase tracking-tight text-right dark:text-slate-400">Amount</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y-2 divide-dashed divide-slate-200 dark:divide-slate-700">
                                {[
                                    { name: 'Regular Payroll', date: 'Oct 10, 2026', status: 'Completed', amount: '$120,450.00', color: 'lime' },
                                    { name: 'Contractor Run', date: 'Oct 05, 2026', status: 'Completed', amount: '$15,200.00', color: 'lime' },
                                    { name: 'Expense Reimbursement', date: 'Oct 02, 2026', status: 'Completed', amount: '$4,150.75', color: 'lime' },
                                    { name: 'Q3 Tax Payment', date: 'Sep 30, 2026', status: 'Processing', amount: '$42,800.00', color: 'blue' },
                                ].map((row, i) => (
                                    <tr key={i} className="group transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                        <td className="px-6 py-4 font-bold text-slate-900 dark:text-white flex items-center gap-3">
                                            <div className="flex h-10 w-10 items-center justify-center rounded-lg border-2 border-slate-900 bg-white shadow-[2px_2px_0_0_#0f172a] transition-colors group-hover:bg-lime-100 dark:border-slate-700 dark:bg-slate-800 dark:shadow-[2px_2px_0_0_#334155] dark:group-hover:bg-slate-700">
                                                <Banknote className="h-5 w-5 text-slate-900 dark:text-white" />
                                            </div>
                                            {row.name}
                                        </td>
                                        <td className="px-6 py-4 font-mono font-bold text-slate-600 dark:text-slate-400">{row.date}</td>
                                        <td className="px-6 py-4">
                                            <span className={`inline-flex items-center rounded-lg border-2 border-slate-900 bg-${row.color}-400 px-2.5 py-1 text-xs font-bold text-slate-900 shadow-[1px_1px_0_0_#0f172a] dark:border-slate-700 dark:bg-${row.color}-900/30 dark:text-${row.color}-400 dark:shadow-[1px_1px_0_0_#334155]`}>
                                                {row.status}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 text-right font-mono font-bold text-slate-900 text-base dark:text-white">{row.amount}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};

