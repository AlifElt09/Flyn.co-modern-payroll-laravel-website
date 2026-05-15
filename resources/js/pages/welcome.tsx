import { Head, Link, usePage } from '@inertiajs/react';
import { dashboard, login, register } from '@/routes';
import { 
    ArrowRight, 
    CheckCircle2, 
    Banknote, 
    Clock, 
    ShieldCheck, 
    Zap,
    Users,
    Wallet
} from 'lucide-react';

export default function Welcome({
    canRegister = true,
}: {
    canRegister?: boolean;
}) {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Creative Payroll - Modern Payroll for Creative Groups" />
            
            <div className="min-h-screen bg-slate-50 font-sans text-slate-900 selection:bg-lime-300 selection:text-slate-900 dark:bg-slate-950 dark:text-slate-50 dark:selection:bg-lime-400 dark:selection:text-slate-900">
                
                {/* Navbar */}
                <header className="sticky top-0 z-50 w-full border-b border-slate-200/80 bg-white/80 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-950/80">
                    <div className="container mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
                        <div className="flex items-center gap-2">
                            <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-white">
                                <Banknote size={20} />
                            </div>
                            <span className="text-xl font-bold tracking-tight">Creative<span className="text-blue-600 dark:text-blue-500">Pay</span></span>
                        </div>
                        
                        <nav className="flex items-center gap-4">
                            {auth.user ? (
                                <Link
                                    href={dashboard()}
                                    className="inline-flex h-9 items-center justify-center rounded-full bg-slate-900 px-5 text-sm font-medium text-white transition-colors hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200"
                                >
                                    Dashboard
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href={login()}
                                        className="text-sm font-medium text-slate-600 transition-colors hover:text-slate-900 dark:text-slate-300 dark:hover:text-white"
                                    >
                                        Log in
                                    </Link>
                                    {canRegister && (
                                        <Link
                                            href={register()}
                                            className="inline-flex h-9 items-center justify-center rounded-full bg-blue-600 px-5 text-sm font-medium text-white transition-colors hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500"
                                        >
                                            Get Started
                                        </Link>
                                    )}
                                </>
                            )}
                        </nav>
                    </div>
                </header>

                {/* Hero Section */}
                <main>
                    <section className="relative overflow-hidden pb-20 pt-24 lg:pb-32 lg:pt-36">
                        <div className="absolute inset-0 -z-10 h-full w-full bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px] [mask-image:radial-gradient(ellipse_50%_50%_at_50%_50%,#000_70%,transparent_100%)] dark:bg-[radial-gradient(#1f2937_1px,transparent_1px)]"></div>
                        
                        {/* Decorative Background Elements */}
                        <div className="absolute -top-24 left-1/2 -z-10 h-[400px] w-[800px] -translate-x-1/2 rounded-full bg-blue-500/20 opacity-50 blur-[100px] dark:bg-blue-600/20"></div>
                        <div className="absolute left-1/2 top-48 -z-10 h-[300px] w-[600px] translate-x-1/4 rounded-full bg-lime-400/20 opacity-50 blur-[100px] dark:bg-lime-500/20"></div>

                        <div className="container mx-auto flex max-w-6xl flex-col items-center px-6 text-center">
                            <div className="mb-6 inline-flex items-center rounded-full border border-lime-200 bg-lime-100/50 px-3 py-1 text-sm font-medium text-lime-800 dark:border-lime-900/50 dark:bg-lime-900/30 dark:text-lime-400">
                                <span className="mr-2 flex h-2 w-2 rounded-full bg-lime-500"></span>
                                Now available for Creative Agencies
                            </div>
                            
                            <h1 className="mb-6 max-w-4xl text-5xl font-extrabold tracking-tight text-slate-900 md:text-6xl lg:text-7xl dark:text-white">
                                Payroll built for the <br />
                                <span className="bg-gradient-to-r from-blue-600 to-lime-500 bg-clip-text text-transparent">modern creative group</span>
                            </h1>
                            
                            <p className="mb-10 max-w-2xl text-lg text-slate-600 md:text-xl dark:text-slate-300">
                                Automate your payroll, manage contractors, and run your creative agency with confidence. The fast, beautiful, and intuitive way to pay your team.
                            </p>
                            
                            <div className="flex flex-col gap-4 sm:flex-row">
                                <Link
                                    href={register()}
                                    className="group inline-flex h-12 items-center justify-center rounded-full bg-blue-600 px-8 text-base font-semibold text-white transition-all hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/25"
                                >
                                    Start Free Trial
                                    <ArrowRight className="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1" />
                                </Link>
                                <a
                                    href="#features"
                                    className="inline-flex h-12 items-center justify-center rounded-full border border-slate-200 bg-white px-8 text-base font-medium text-slate-900 transition-colors hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-white dark:hover:bg-slate-800/80"
                                >
                                    See how it works
                                </a>
                            </div>

                            {/* Hero Mockup */}
                            <div className="mt-20 w-full max-w-5xl">
                                <div className="relative rounded-2xl border border-slate-200/50 bg-white/50 p-2 shadow-2xl shadow-blue-900/5 backdrop-blur-xl dark:border-slate-800/50 dark:bg-slate-900/50 dark:shadow-blue-900/20">
                                    <div className="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-blue-500/50 to-transparent"></div>
                                    <div className="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950">
                                        <div className="flex items-center gap-2 border-b border-slate-200 bg-slate-100 px-4 py-3 dark:border-slate-800 dark:bg-slate-900">
                                            <div className="flex gap-1.5">
                                                <div className="h-3 w-3 rounded-full bg-red-400"></div>
                                                <div className="h-3 w-3 rounded-full bg-amber-400"></div>
                                                <div className="h-3 w-3 rounded-full bg-green-400"></div>
                                            </div>
                                        </div>
                                        <div className="p-6 sm:p-10">
                                            <div className="grid gap-6 md:grid-cols-3">
                                                <div className="col-span-2 space-y-6">
                                                    <div className="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                                                        <div>
                                                            <p className="text-sm font-medium text-slate-500 dark:text-slate-400">Next Payroll Run</p>
                                                            <p className="text-2xl font-bold text-slate-900 dark:text-white">Friday, Oct 24</p>
                                                        </div>
                                                        <div className="flex h-12 w-12 items-center justify-center rounded-full bg-lime-100 text-lime-600 dark:bg-lime-900/30 dark:text-lime-400">
                                                            <Clock size={24} />
                                                        </div>
                                                    </div>
                                                    
                                                    <div className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                                                        <h3 className="mb-4 font-semibold text-slate-900 dark:text-white">Recent Payouts</h3>
                                                        <div className="space-y-4">
                                                            {[1, 2, 3].map((i) => (
                                                                <div key={i} className="flex items-center justify-between border-b border-slate-100 pb-4 last:border-0 last:pb-0 dark:border-slate-800">
                                                                    <div className="flex items-center gap-3">
                                                                        <div className="h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900/30"></div>
                                                                        <div>
                                                                            <p className="font-medium text-slate-900 dark:text-white">Creative Director</p>
                                                                            <p className="text-xs text-slate-500 dark:text-slate-400">Salary</p>
                                                                        </div>
                                                                    </div>
                                                                    <p className="font-semibold text-slate-900 dark:text-white">$4,250.00</p>
                                                                </div>
                                                            ))}
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div className="space-y-6">
                                                    <div className="rounded-xl border border-slate-200 bg-blue-600 p-6 text-white shadow-md">
                                                        <p className="mb-1 text-blue-100">Total Payroll</p>
                                                        <p className="mb-6 text-3xl font-bold">$24,500.00</p>
                                                        <button className="w-full rounded-lg bg-white py-2.5 text-sm font-semibold text-blue-600 transition-colors hover:bg-blue-50">
                                                            Run Payroll
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {/* Features Section */}
                    <section id="features" className="py-20 lg:py-32">
                        <div className="container mx-auto max-w-6xl px-6">
                            <div className="mb-16 text-center">
                                <h2 className="mb-4 text-3xl font-bold tracking-tight text-slate-900 md:text-4xl dark:text-white">
                                    Everything you need to pay your team
                                </h2>
                                <p className="mx-auto max-w-2xl text-lg text-slate-600 dark:text-slate-400">
                                    Designed specifically for the dynamic needs of design agencies, studios, and creative groups.
                                </p>
                            </div>

                            <div className="grid gap-8 md:grid-cols-3">
                                {[
                                    {
                                        icon: <Zap className="h-6 w-6 text-lime-500" />,
                                        title: "Lightning Fast Runs",
                                        desc: "Run payroll in minutes, not hours. Automated calculations for taxes, benefits, and deductions."
                                    },
                                    {
                                        icon: <Users className="h-6 w-6 text-blue-500" />,
                                        title: "Contractor Management",
                                        desc: "Easily manage and pay 1099 contractors, freelancers, and full-time employees all in one place."
                                    },
                                    {
                                        icon: <ShieldCheck className="h-6 w-6 text-lime-500" />,
                                        title: "Automated Compliance",
                                        desc: "We handle local, state, and federal tax filings automatically so you can focus on creative work."
                                    },
                                    {
                                        icon: <Wallet className="h-6 w-6 text-blue-500" />,
                                        title: "Flexible Benefits",
                                        desc: "Offer health insurance, 401(k)s, and custom perks designed for modern creative professionals."
                                    },
                                    {
                                        icon: <Banknote className="h-6 w-6 text-lime-500" />,
                                        title: "Next-Day Direct Deposit",
                                        desc: "Keep your team happy with fast, reliable payments straight to their bank accounts."
                                    },
                                    {
                                        icon: <CheckCircle2 className="h-6 w-6 text-blue-500" />,
                                        title: "Seamless Integrations",
                                        desc: "Connects beautifully with your favorite time tracking and accounting software."
                                    }
                                ].map((feature, i) => (
                                    <div key={i} className="rounded-2xl border border-slate-200 bg-white p-8 transition-shadow hover:shadow-lg hover:shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900/50 dark:hover:shadow-slate-900/50">
                                        <div className="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-50 dark:bg-slate-800">
                                            {feature.icon}
                                        </div>
                                        <h3 className="mb-3 text-xl font-semibold text-slate-900 dark:text-white">{feature.title}</h3>
                                        <p className="text-slate-600 dark:text-slate-400">{feature.desc}</p>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>
                    
                    {/* CTA Section */}
                    <section className="py-20 lg:py-32">
                        <div className="container mx-auto max-w-6xl px-6">
                            <div className="relative overflow-hidden rounded-3xl bg-blue-600 px-6 py-20 text-center shadow-2xl sm:px-16 lg:px-24">
                                <div className="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-blue-500 blur-3xl"></div>
                                <div className="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-lime-400/30 blur-3xl"></div>
                                
                                <div className="relative z-10">
                                    <h2 className="mx-auto mb-6 max-w-2xl text-3xl font-bold tracking-tight text-white md:text-5xl">
                                        Ready to streamline your creative payroll?
                                    </h2>
                                    <p className="mx-auto mb-10 max-w-xl text-lg text-blue-100">
                                        Join hundreds of creative agencies who have switched to CreativePay. Setup takes less than 15 minutes.
                                    </p>
                                    <Link
                                        href={register()}
                                        className="inline-flex h-14 items-center justify-center rounded-full bg-lime-400 px-8 text-lg font-semibold text-slate-900 transition-colors hover:bg-lime-500"
                                    >
                                        Get Started for Free
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </section>
                </main>

                {/* Footer */}
                <footer className="border-t border-slate-200 bg-white py-12 dark:border-slate-800 dark:bg-slate-950">
                    <div className="container mx-auto max-w-6xl px-6">
                        <div className="flex flex-col items-center justify-between gap-6 md:flex-row">
                            <div className="flex items-center gap-2">
                                <div className="flex h-6 w-6 items-center justify-center rounded bg-blue-600 text-white">
                                    <Banknote size={14} />
                                </div>
                                <span className="text-lg font-bold">Creative<span className="text-blue-600">Pay</span></span>
                            </div>
                            <p className="text-sm text-slate-500 dark:text-slate-400">
                                &copy; {new Date().getFullYear()} CreativePay Inc. All rights reserved.
                            </p>
                            <div className="flex gap-4 text-sm text-slate-500 dark:text-slate-400">
                                <a href="#" className="hover:text-slate-900 dark:hover:text-white">Privacy</a>
                                <a href="#" className="hover:text-slate-900 dark:hover:text-white">Terms</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}
