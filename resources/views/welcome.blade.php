<x-layout title="flyn.co - Modern Payroll for Creatives">
    <style>
        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        .animate-marquee-infinite {
            display: flex;
            width: max-content;
            gap: 2.5rem;
            animation: marquee 60s linear infinite;
            will-change: transform;
        }
        .animate-marquee-infinite:hover {
            animation-play-state: paused;
        }
        .marquee-card {
            width: 420px;
            flex-shrink: 0;
            border-radius: 3rem;
            background: white;
            padding: 3rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.03), 0 0 0 1px rgba(0, 0, 0, 0.02);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .marquee-card:hover {
            transform: translateY(-1rem) scale(1.02);
            border-color: #3b82f640;
            box-shadow: 0 40px 80px -15px rgba(59, 130, 246, 0.15);
        }
    </style>

    <x-navbar />

    <main class="md:pb-0 pb-16"> <!-- Extra padding for mobile bottom nav -->
        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-slate-50 pt-36 pb-20 lg:pt-56 lg:pb-40">
            <!-- Subtle gradient background -->
            <div class="absolute top-0 left-1/2 w-full -translate-x-1/2 opacity-30">
                <div class="absolute inset-x-0 top-0 h-[600px] bg-gradient-to-b from-blue-100 to-transparent"></div>
            </div>
            
            <!-- Interactive Gradient Balls -->
            <div class="absolute top-1/4 -left-32 h-[500px] w-[500px] animate-[spin_8s_linear_infinite] rounded-full bg-blue-500/10 blur-[100px] mix-blend-multiply transition-transform duration-1000 hover:scale-125"></div>
            <div class="absolute top-1/3 -right-32 h-[400px] w-[400px] animate-[spin_6s_linear_infinite_reverse] rounded-full bg-lime-400/20 blur-[100px] mix-blend-multiply transition-transform duration-1000 hover:scale-125"></div>
            <div class="absolute -bottom-32 left-1/3 h-[600px] w-[600px] animate-[pulse_6s_ease-in-out_infinite] rounded-full bg-blue-300/10 blur-[120px] mix-blend-multiply transition-transform duration-1000 hover:scale-125"></div>
            
            <div class="container relative z-10 mx-auto flex max-w-[1400px] flex-col items-center px-6 text-center">
                <div class="mb-8 inline-flex items-center rounded-full border border-blue-200/60 bg-blue-50/50 px-4 py-2 text-sm font-semibold text-blue-700 backdrop-blur-sm shadow-sm transition-transform hover:scale-105 cursor-default">
                    <span class="mr-2 flex h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
                    Built exclusively for Creative Agencies
                </div>
                
                <h1 class="mb-10 max-w-5xl text-6xl font-extrabold tracking-tight text-slate-900 sm:text-7xl lg:text-8xl leading-tight">
                    Run your payroll with <br class="hidden sm:block" />
                    <span class="text-blue-600 relative inline-block group">
                        absolute clarity
                        <span class="absolute -bottom-2 left-0 w-full h-2 bg-lime-400 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500"></span>
                    </span>
                </h1>
                
                <p class="mb-12 max-w-3xl text-xl text-slate-600 sm:text-2xl leading-relaxed">
                    flyn.co brings seamless automation, intuitive design, and next-level speed to your team's payroll and contractor management.
                </p>
                
                <div class="flex flex-col gap-6 sm:flex-row">
                    <a href="{{ route('register') }}" class="group inline-flex h-16 items-center justify-center rounded-full bg-slate-900 px-10 text-lg font-bold text-white transition-all hover:bg-slate-800 hover:shadow-2xl hover:shadow-slate-900/30 hover:-translate-y-1">
                        Start Free Trial
                        <svg class="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="#how-it-works" class="inline-flex h-16 items-center justify-center rounded-full border-2 border-slate-200 bg-white px-10 text-lg font-bold text-slate-900 transition-all hover:bg-slate-50 hover:border-slate-300 hover:shadow-lg hover:-translate-y-1">
                        See How it Works
                    </a>
                </div>

                <div class="mt-16 w-full max-w-3xl text-center">
                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-widest mb-4">Join 500+ creative teams already on board</p>
                </div>
            </div>
        </section>

        <!-- About Section (Interactive) -->
        <section id="about" class="py-24 bg-white relative overflow-hidden">
            <!-- Interactive background blobs -->
            <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-blue-500/5 blur-3xl transition-transform duration-1000 hover:scale-150"></div>
            <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-lime-400/10 blur-3xl transition-transform duration-1000 hover:scale-150"></div>
            
            <div class="container relative z-10 mx-auto max-w-[1400px] px-6">
                <div class="grid lg:grid-cols-2 gap-20 items-center">
                    <div class="space-y-10">
                        <div class="inline-flex items-center rounded-full border border-lime-200 bg-lime-50 px-4 py-2 text-sm font-bold text-lime-700 cursor-default hover:bg-lime-100 transition-colors shadow-sm">
                            About Us
                        </div>
                        <h2 class="text-5xl font-extrabold tracking-tight text-slate-900 sm:text-6xl leading-tight">
                            We're designers <br/> <span class="text-blue-600 relative group cursor-default">
                                building for designers.
                                <span class="absolute -bottom-2 left-0 w-0 h-2 bg-lime-400 transition-all duration-300 group-hover:w-full"></span>
                            </span>
                        </h2>
                        <p class="text-lg text-slate-600 leading-relaxed transition-all duration-300 hover:text-slate-900">
                            flyn.co was born out of frustration. As a creative agency, we found ourselves spending more time managing spreadsheets, chasing 1099s, and figuring out local tax laws than actually doing what we love: creating.
                        </p>
                        <p class="text-lg text-slate-600 leading-relaxed transition-all duration-300 hover:text-slate-900">
                            We built a platform that treats payroll not as a tedious chore, but as a seamless part of your agency's operational workflow.
                        </p>
                        <div class="flex gap-4 pt-4">
                            <a href="#how-it-works" class="group inline-flex items-center text-base font-semibold text-blue-600 hover:text-blue-700">
                                See our workflow 
                                <svg class="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Interactive Bento Grid -->
                    <div class="grid grid-cols-2 gap-6">
                        <div class="group relative overflow-hidden rounded-[2rem] bg-slate-50 p-10 transition-all duration-500 hover:bg-blue-600 hover:text-white hover:shadow-2xl hover:shadow-blue-600/30 hover:-translate-y-2 cursor-default border border-slate-100 hover:border-blue-500">
                            <div class="mb-6 text-5xl font-extrabold text-slate-900 group-hover:text-white transition-colors duration-500 tracking-tight">$2B+</div>
                            <p class="text-lg font-bold text-slate-500 group-hover:text-blue-100 transition-colors duration-500">Payroll Processed</p>
                            <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-20 transition-all duration-500 group-hover:scale-110">
                                <svg class="h-40 w-40" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                            </div>
                        </div>
                        
                        <div class="group relative overflow-hidden rounded-[2rem] bg-slate-50 p-10 transition-all duration-500 hover:bg-lime-400 hover:shadow-2xl hover:shadow-lime-400/30 hover:-translate-y-2 cursor-default mt-12 border border-slate-100 hover:border-lime-400">
                            <div class="mb-6 text-5xl font-extrabold text-slate-900 transition-colors duration-500 tracking-tight">99.9%</div>
                            <p class="text-lg font-bold text-slate-500 transition-colors duration-500 group-hover:text-slate-800">Tax Compliance Accuracy</p>
                            <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:opacity-20 transition-all duration-500 group-hover:scale-110">
                                <svg class="h-40 w-40 text-slate-900" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                        </div>

                        <div class="group relative overflow-hidden rounded-[2rem] bg-slate-50 p-10 transition-all duration-500 hover:bg-slate-900 hover:text-white hover:shadow-2xl hover:shadow-slate-900/30 hover:-translate-y-2 cursor-default col-span-2 border border-slate-100 hover:border-slate-800">
                            <div class="flex items-center justify-between mb-6">
                                <div class="text-5xl font-extrabold text-slate-900 group-hover:text-white transition-colors duration-500 tracking-tight">500+</div>
                                <div class="flex -space-x-4 transition-transform duration-500 group-hover:scale-110">
                                    <div class="h-12 w-12 rounded-full bg-blue-500 border-4 border-white group-hover:border-slate-900 transition-colors duration-500 shadow-sm"></div>
                                    <div class="h-12 w-12 rounded-full bg-lime-400 border-4 border-white group-hover:border-slate-900 transition-colors duration-500 shadow-sm"></div>
                                    <div class="h-12 w-12 rounded-full bg-slate-300 border-4 border-white group-hover:border-slate-900 transition-colors duration-500 shadow-sm"></div>
                                </div>
                            </div>
                            <p class="text-lg font-bold text-slate-500 group-hover:text-slate-300 transition-colors duration-500">Creative Agencies Trust Us</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Logos Section -->
        @if($companyLogos->isNotEmpty())
        <section class="border-y border-slate-100 bg-white py-12 hidden md:block">
            <div class="container mx-auto max-w-6xl px-6 text-center">
                <p class="mb-6 text-xs font-medium text-slate-500 uppercase tracking-widest">TRUSTED BY INNOVATIVE AGENCIES</p>
                <div class="flex flex-wrap items-center justify-center gap-8 md:gap-16 opacity-50 grayscale transition-all hover:grayscale-0">
                    @foreach($companyLogos as $logo)
                        <img src="{{ Storage::url($logo->image_path) }}" alt="{{ $logo->name }}" class="h-10 md:h-12 object-contain">
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- How It Works Section -->
        <section id="how-it-works" class="py-32 bg-slate-50 relative overflow-hidden">
            <!-- Interactive background blobs -->
            <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full bg-blue-500/5 blur-3xl"></div>
            <div class="absolute -bottom-40 -right-40 h-96 w-96 rounded-full bg-lime-400/5 blur-3xl"></div>
            
            <div class="container relative z-10 mx-auto max-w-[1400px] px-6">
                <div class="text-center mb-24">
                    <div class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-bold text-blue-700 cursor-default hover:bg-blue-100 transition-colors shadow-sm mb-8">
                        Process
                    </div>
                    <h2 class="text-5xl font-extrabold tracking-tight text-slate-900 sm:text-6xl leading-tight mb-8">
                        How it <span class="text-blue-600 relative group cursor-default">works<span class="absolute -bottom-2 left-0 w-0 h-2 bg-lime-400 transition-all duration-300 group-hover:w-full"></span></span>
                    </h2>
                    <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                        We've designed a workflow that gets you from onboarding to your first payroll run in three simple steps.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-12 relative">
                    <!-- Connecting line for desktop -->
                    <div class="hidden md:block absolute top-8 left-[16%] right-[16%] h-0.5 bg-slate-200"></div>

                    @php
                        $steps = [
                            ['<rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>', 'Connect your bank', 'Link your business accounts securely. We verify them instantly so you\'re ready to fund your payroll.', 'blue'],
                            ['<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>', 'Add your team', 'Import your team members or invite them to self-onboard. We handle W-2s and 1099s simultaneously.', 'lime'],
                            ['<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>', 'Run payroll', 'Review hours, verify amounts, and click approve. We handle all the math, taxes, and direct deposits.', 'slate']
                        ];
                    @endphp

                    @foreach($steps as $step)
                        <div class="relative flex flex-col items-center text-center">
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-{{ $step[3] === 'slate' ? 'slate-900' : ($step[3] === 'lime' ? 'lime-400' : 'blue-600') }} text-{{ $step[3] === 'lime' ? 'slate-900' : 'white' }} shadow-lg shadow-[var(--tw-shadow-color)] z-10 mb-6 transition-transform hover:scale-110">
                                <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $step[0] !!}</svg>
                            </div>
                            <h3 class="text-xl font-semibold text-slate-900 mb-3">{{ $step[1] }}</h3>
                            <p class="text-slate-600 leading-relaxed">{{ $step[2] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-32 bg-white relative overflow-hidden">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
            
            <!-- Interactive background blobs -->
            <div class="absolute top-1/2 -right-40 -translate-y-1/2 h-96 w-96 rounded-full bg-blue-500/5 blur-3xl"></div>
            
            <div class="container relative z-10 mx-auto max-w-[1400px] px-6">
                <div class="mb-24">
                    <div class="inline-flex items-center rounded-full border border-lime-200 bg-lime-50 px-4 py-2 text-sm font-bold text-lime-700 cursor-default hover:bg-lime-100 transition-colors shadow-sm mb-8">
                        Features
                    </div>
                    <h2 class="text-5xl font-extrabold tracking-tight text-slate-900 sm:text-6xl leading-tight mb-8">
                        A smarter way to <br/> <span class="text-blue-600 relative group cursor-default">pay your team<span class="absolute -bottom-2 left-0 w-0 h-2 bg-lime-400 transition-all duration-300 group-hover:w-full"></span></span>
                    </h2>
                    <p class="text-xl text-slate-600 max-w-3xl leading-relaxed">
                        We've stripped away the complexity of traditional payroll to give you a clean, seamless experience tailored for creative workflows.
                    </p>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @php
                        $features = [
                            ['Instant Runs', 'Run payroll in minutes. Automated calculations for taxes, benefits, and local deductions.', 'blue', '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>'],
                            ['Contractor Sync', 'Easily manage and pay 1099 contractors alongside full-time employees.', 'lime', '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
                            ['Auto-Compliance', 'We handle local, state, and federal tax filings automatically behind the scenes.', 'slate', '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2-1 4-2 7-2 2.89 0 4.75 1 6.83 2A1 1 0 0 1 20 6z"/><path d="m9 12 2 2 4-4"/>'],
                        ];
                    @endphp

                    @foreach($features as $feat)
                        <div class="group rounded-3xl border border-slate-100 bg-slate-50/50 p-8 transition-all hover:bg-white hover:shadow-xl hover:shadow-slate-200/50 hover:border-slate-200">
                            <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-{{ $feat[2] === 'slate' ? 'slate-200' : ($feat[2] === 'lime' ? 'lime-100' : $feat[2].'-100') }} text-{{ $feat[2] === 'slate' ? 'slate-600' : ($feat[2] === 'lime' ? 'lime-700' : $feat[2].'-600') }} transition-transform group-hover:scale-110">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $feat[3] !!}</svg>
                            </div>
                            <h3 class="mb-3 text-xl font-semibold text-slate-900">{{ $feat[0] }}</h3>
                            <p class="text-slate-600 leading-relaxed">{{ $feat[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="py-32 bg-white border-t border-slate-100 relative overflow-hidden">
            <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-blue-500/5 blur-3xl"></div>

            <div class="container relative z-10 mx-auto max-w-5xl px-6">
                <div class="text-center mb-24">
                    <div class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-bold text-slate-700 cursor-default hover:bg-slate-100 transition-colors shadow-sm mb-8">
                        FAQ
                    </div>
                    <h2 class="text-5xl font-extrabold tracking-tight text-slate-900 sm:text-6xl leading-tight mb-8">
                        Frequently asked <span class="text-blue-600 relative group cursor-default">questions<span class="absolute -bottom-2 left-0 w-0 h-2 bg-lime-400 transition-all duration-300 group-hover:w-full"></span></span>
                    </h2>
                    <p class="text-xl text-slate-600 leading-relaxed">
                        Everything you need to know about flyn.co and how it works.
                    </p>
                </div>
                
                <div class="space-y-4">
                    @php
                        $faqs = [
                            ['How long does it take to switch to flyn.co?', 'Most agencies are fully set up and ready to run their first payroll in under 15 minutes. Our onboarding flow guides you step-by-step through connecting your bank and adding your team.'],
                            ['Can I pay international contractors?', 'Currently, flyn.co supports US-based W-2 employees and 1099 contractors. We are actively working on rolling out international contractor payments in the near future.'],
                            ['Do you handle tax filings automatically?', 'Yes! We automatically calculate, deduct, and file all necessary local, state, and federal taxes on your behalf. You never have to worry about missing a deadline.'],
                            ['Is my financial data secure?', 'Absolutely. We use bank-level 256-bit encryption to secure all sensitive data. We never store your raw banking credentials, utilizing secure tokens via our financial partners instead.']
                        ];
                    @endphp
                    
                    @foreach($faqs as $faq)
                        <details class="group rounded-2xl border border-slate-200 bg-white p-6 transition-all duration-300 hover:border-blue-200 hover:shadow-md open:bg-slate-50 open:shadow-sm">
                            <summary class="flex cursor-pointer items-center justify-between text-lg font-semibold text-slate-900 group-hover:text-blue-600 transition-colors list-none [&::-webkit-details-marker]:hidden">
                                {{ $faq[0] }}
                                <span class="ml-4 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 transition-transform duration-300 group-open:rotate-45 group-open:bg-blue-100 group-open:text-blue-600">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                </span>
                            </summary>
                            <p class="mt-4 text-slate-600 leading-relaxed pr-8 animate-[fade-in_0.3s_ease-out]">
                                {{ $faq[1] }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Marquee Reviews Section -->
        <section id="reviews" class="py-32 bg-slate-50 overflow-hidden border-t border-slate-100 relative">
            <!-- Interactive background blobs -->
            <div class="absolute top-1/4 -right-40 h-96 w-96 rounded-full bg-blue-500/5 blur-3xl"></div>
            <div class="absolute bottom-1/4 -left-40 h-96 w-96 rounded-full bg-lime-400/5 blur-3xl"></div>

            <div class="container mx-auto max-w-[1400px] px-6 text-center mb-24 relative z-10">
                <div class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-bold text-blue-700 cursor-default hover:bg-blue-100 transition-colors shadow-sm mb-8">
                    Reviews
                </div>
                <h2 class="text-5xl font-extrabold tracking-tight text-slate-900 sm:text-6xl leading-tight mb-8">
                    Loved by <span class="text-blue-600 relative group cursor-default">teams like yours<span class="absolute -bottom-2 left-0 w-0 h-2 bg-lime-400 transition-all duration-300 group-hover:w-full"></span></span>
                </h2>
                <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                    Hear from the founders and finance leads who switched to flyn.co to handle their agency payroll.
                </p>
            </div>

            @if($reviews->isNotEmpty())
            <!-- Improved Marquee Container -->
            <div class="relative w-full overflow-hidden mb-24 px-6">
                <!-- Fade Gradients for smooth edges -->
                <div class="absolute inset-y-0 left-0 z-10 w-32 bg-gradient-to-r from-slate-50 to-transparent pointer-events-none"></div>
                <div class="absolute inset-y-0 right-0 z-10 w-32 bg-gradient-to-l from-slate-50 to-transparent pointer-events-none"></div>

                <!-- Smooth Infinite Marquee -->
                <div class="animate-marquee-infinite py-8">
                    @php
                        // Ensure we have enough items for a smooth loop
                        $marqueeItems = $reviews;
                        while($marqueeItems->count() < 10) {
                            $marqueeItems = $marqueeItems->concat($reviews);
                        }
                    @endphp
                    @foreach(range(1, 2) as $iteration)
                        @foreach($marqueeItems as $review)
                            <div class="marquee-card group">
                                <div class="flex items-center gap-1.5 mb-8 text-lime-400">
                                    @foreach(range(1, 5) as $star)
                                        <svg class="h-6 w-6 {{ $star <= $review->rating ? 'fill-current' : 'text-slate-100' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    @endforeach
                                </div>
                                <p class="mb-10 text-xl font-medium leading-relaxed text-slate-800 tracking-tight">
                                    "{{ $review->content }}"
                                </p>
                                <div class="flex items-center gap-5">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl {{ $review->color }} text-white font-black text-xl shadow-lg uppercase transition-all duration-500 group-hover:rotate-12 group-hover:scale-110 overflow-hidden">
                                        @if($review->user->avatar)
                                            <img src="{{ asset('storage/' . $review->user->avatar) }}" alt="{{ $review->user->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($review->user->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-lg font-bold text-slate-900 leading-none mb-2">{{ $review->user->name }}</p>
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">{{ $review->role ?: 'Verified User' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
            @endif

            <div class="text-center relative z-10">
                <a href="{{ route('reviews.index') }}" class="group inline-flex h-16 items-center justify-center rounded-full border-2 border-slate-200 bg-white px-10 text-lg font-bold text-slate-900 transition-all hover:bg-slate-50 hover:border-slate-300 hover:shadow-xl hover:-translate-y-1">
                    View all reviews
                    <svg class="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </section>
        
        <!-- Modern Split CTA Section -->
        <section class="py-32 bg-white relative">
            <!-- Add some interactive blur balls to the CTA background -->
            <div class="absolute top-0 right-0 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl"></div>
            
            <div class="container mx-auto max-w-[1400px] px-6 relative z-10">
                <div class="overflow-hidden rounded-[3rem] bg-slate-900 text-white shadow-2xl transition-transform duration-500 hover:shadow-blue-600/20 hover:-translate-y-2">
                    <div class="grid lg:grid-cols-2">
                        <div class="p-16 lg:p-24 flex flex-col justify-center">
                            <h2 class="mb-6 text-4xl font-extrabold tracking-tight sm:text-5xl leading-tight">
                                Ready for modern payroll?
                            </h2>
                            <p class="mb-10 text-xl text-slate-400 leading-relaxed">
                                Join hundreds of creative agencies who have switched to flyn.co. Setup takes less than 15 minutes.
                            </p>
                            <div class="flex flex-wrap items-center gap-6">
                                <a href="{{ route('register') }}" class="inline-flex h-16 items-center justify-center rounded-full bg-blue-600 px-10 text-lg font-bold text-white transition-all hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/30 hover:scale-105">
                                    Get Started Free
                                </a>
                                <a href="#" class="inline-flex h-16 items-center justify-center rounded-full border-2 border-slate-700 px-10 text-lg font-bold text-slate-300 hover:bg-slate-800 hover:text-white hover:border-slate-600 transition-all">
                                    Talk to sales
                                </a>
                            </div>
                        </div>
                        <div class="relative hidden md:block h-full min-h-[400px]">
                            <img src="{{ asset('images/people_working_cta.png') }}" alt="Creative team working together" class="absolute inset-0 h-full w-full object-cover">
                            <!-- Gradient overlay to blend image smoothly into the dark CTA -->
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/40 to-transparent"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-footer />
</x-layout>
