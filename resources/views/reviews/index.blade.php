<x-layout title="Reviews - flyn.co">
    <style>
        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        .animate-marquee-infinite {
            display: flex;
            width: max-content;
            gap: 2.5rem;
            animation: marquee 50s linear infinite;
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

    <main class="pt-40 pb-24 relative overflow-hidden">
        <!-- Interactive background blobs -->
        <div class="absolute top-20 -right-40 h-96 w-96 rounded-full bg-blue-500/5 blur-3xl"></div>
        <div class="absolute top-1/2 -left-40 h-96 w-96 rounded-full bg-lime-400/5 blur-3xl"></div>

        <div class="container relative z-10 mx-auto max-w-[1400px] px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-24">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-bold text-blue-700 cursor-default hover:bg-blue-100 transition-colors shadow-sm mb-8">
                        Wall of Love
                    </div>
                    <h1 class="text-6xl font-extrabold tracking-tight text-slate-900 sm:text-7xl leading-tight mb-8">
                        Loved by <br/> <span class="text-blue-600 relative group cursor-default">teams like yours<span class="absolute -bottom-2 left-0 w-0 h-2 bg-lime-400 transition-all duration-300 group-hover:w-full"></span></span>
                    </h1>
                    <p class="text-xl text-slate-600 leading-relaxed max-w-2xl">
                        Join hundreds of creative agencies who trust flyn.co to handle their payroll with precision and style.
                    </p>
                </div>
                <div class="pb-4">
                    <a href="#write-review" class="inline-flex h-16 items-center justify-center rounded-full bg-slate-900 px-10 text-lg font-black text-white transition-all hover:bg-slate-800 hover:shadow-2xl hover:shadow-slate-900/30 hover:-translate-y-1">
                        Write a Review
                    </a>
                </div>
            </div>
            
            <!-- Endless Marquee Section -->
            @if(isset($allReviews) && $allReviews->isNotEmpty())
            <div class="relative w-full overflow-hidden mb-24 -mx-6 px-6">
                <!-- Fade Gradients for smooth edges -->
                <div class="absolute inset-y-0 left-0 z-10 w-32 bg-gradient-to-r from-white to-transparent pointer-events-none"></div>
                <div class="absolute inset-y-0 right-0 z-10 w-32 bg-gradient-to-l from-white to-transparent pointer-events-none"></div>
                
                <div class="animate-marquee-infinite py-4">
                    @php
                        // Ensure we have enough items for a smooth loop
                        $marqueeItems = $allReviews;
                        while($marqueeItems->count() < 10) {
                            $marqueeItems = $marqueeItems->concat($allReviews);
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

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
                <div class="bg-blue-600 rounded-[2.5rem] p-10 text-white shadow-2xl shadow-blue-600/20">
                    <div class="text-5xl font-black mb-2 tracking-tighter">4.9/5</div>
                    <div class="flex gap-1 mb-4">
                        @foreach(range(1, 5) as $i)
                            <svg class="h-6 w-6 fill-current text-lime-400" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        @endforeach
                    </div>
                    <p class="text-blue-100 font-medium">Average user rating based on over 500+ agencies.</p>
                </div>
                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-xl shadow-slate-200/50">
                    <div class="text-5xl font-black mb-2 tracking-tighter text-slate-900">98%</div>
                    <div class="h-2 w-full bg-slate-100 rounded-full mb-4 overflow-hidden">
                        <div class="h-full w-[98%] bg-lime-400"></div>
                    </div>
                    <p class="text-slate-500 font-medium">Customer satisfaction rate since our initial launch.</p>
                </div>
                <div class="bg-slate-900 rounded-[2.5rem] p-10 text-white shadow-2xl">
                    <div class="text-5xl font-black mb-2 tracking-tighter text-white">500+</div>
                    <div class="flex -space-x-4 mb-4">
                        @foreach(range(1, 4) as $i)
                            <div class="h-10 w-10 rounded-full border-4 border-slate-900 bg-slate-800 overflow-hidden">
                                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-lime-300"></div>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-slate-400 font-medium">Agencies from around the globe trust us.</p>
                </div>
            </div>

            <!-- Reviews Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                @foreach($reviews as $review)
                    <div class="group relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-8 transition-all duration-500 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-600/10">
                        <div class="flex items-center gap-1 mb-6 text-lime-500">
                            @foreach(range(1, 5) as $star)
                                <svg class="h-5 w-5 {{ $star <= $review->rating ? 'fill-current' : 'text-slate-100' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            @endforeach
                        </div>
                        <p class="mb-8 text-xl font-medium leading-relaxed text-slate-800">
                            "{{ $review->content }}"
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl {{ $review->color }} text-white font-black text-xl shadow-lg uppercase transition-transform group-hover:scale-110 overflow-hidden">
                                @if($review->user->avatar)
                                    <img src="{{ asset('storage/' . $review->user->avatar) }}" alt="{{ $review->user->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ substr($review->user->name, 0, 1) }}
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 text-lg">{{ $review->user->name }}</p>
                                <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest">{{ $review->role ?: 'User' }}{{ $review->company ? ' @ ' . $review->company : '' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mb-24 flex justify-center">
                {{ $reviews->links() }}
            </div>

            <!-- Add Review Form Section -->
            <section id="write-review" class="relative py-24 rounded-[3rem] bg-slate-900 overflow-hidden">
                <!-- Interactive Blobs -->
                <div class="absolute top-0 right-0 h-96 w-96 rounded-full bg-blue-600/20 blur-[100px]"></div>
                <div class="absolute bottom-0 left-0 h-96 w-96 rounded-full bg-lime-400/10 blur-[100px]"></div>

                <div class="container relative z-10 mx-auto max-w-2xl px-6">
                    <div class="text-center mb-12">
                        <h2 class="text-4xl font-extrabold text-white mb-4 tracking-tight">Share your <span class="text-lime-400 underline decoration-blue-600 underline-offset-8">experience</span></h2>
                        <p class="text-slate-400 text-lg">Help others discover how flyn.co transformed your payroll workflow.</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/5 p-10 backdrop-blur-xl shadow-2xl">
                        @auth
                            @if(session('success'))
                                <div class="mb-8 rounded-2xl bg-lime-400/10 p-6 text-center border border-lime-400/20">
                                    <p class="text-lime-400 font-bold text-lg">{{ session('success') }}</p>
                                </div>
                            @endif

                            <form action="{{ route('reviews.store') }}" method="POST" class="space-y-8">
                                @csrf
                                <div>
                                    <label for="rating" class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Rating</label>
                                    <div class="grid grid-cols-5 gap-4">
                                        @foreach(range(5, 1) as $val)
                                            <label class="cursor-pointer group">
                                                <input type="radio" name="rating" value="{{ $val }}" class="peer hidden" {{ $val === 5 ? 'checked' : '' }}>
                                                <div class="flex h-14 items-center justify-center rounded-2xl border-2 border-white/10 bg-white/5 transition-all group-hover:bg-white/10 peer-checked:bg-lime-400 peer-checked:border-lime-400 peer-checked:text-slate-900 text-white font-bold text-xl">
                                                    {{ $val }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="company" class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Company</label>
                                        <input type="text" name="company" id="company" class="w-full rounded-2xl border-2 border-white/10 bg-white/5 px-6 py-4 text-white focus:border-blue-500 focus:outline-none transition-all placeholder:text-slate-600" placeholder="e.g. Acme Corp">
                                    </div>
                                    <div>
                                        <label for="role" class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Role</label>
                                        <input type="text" name="role" id="role" class="w-full rounded-2xl border-2 border-white/10 bg-white/5 px-6 py-4 text-white focus:border-blue-500 focus:outline-none transition-all placeholder:text-slate-600" placeholder="e.g. Founder">
                                    </div>
                                </div>

                                <div>
                                    <label for="content" class="block text-sm font-bold text-slate-400 uppercase tracking-widest mb-3">Review</label>
                                    <textarea name="content" id="content" rows="4" required class="w-full rounded-2xl border-2 border-white/10 bg-white/5 px-6 py-4 text-white focus:border-blue-500 focus:outline-none transition-all placeholder:text-slate-600" placeholder="Tell us what you love about flyn.co..."></textarea>
                                </div>

                                <button type="submit" class="w-full rounded-2xl bg-blue-600 py-5 text-lg font-black text-white transition-all hover:bg-blue-500 hover:shadow-2xl hover:shadow-blue-600/40 hover:-translate-y-1">
                                    Post Your Review
                                </button>
                            </form>
                        @else
                            <div class="flex flex-col items-center justify-center py-10 text-center">
                                <div class="h-20 w-20 rounded-3xl bg-white/10 flex items-center justify-center mb-6 text-white">
                                    <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </div>
                                <p class="text-white text-xl font-bold mb-6">You need to be logged in to review</p>
                                <a href="{{ route('login') }}" class="inline-flex h-16 items-center justify-center rounded-full bg-lime-400 px-10 text-lg font-bold text-slate-900 transition-all hover:bg-lime-300 hover:shadow-2xl hover:shadow-lime-400/20">
                                    Log in to Review
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </section>
        </div>
    </main>

    <x-footer />
</x-layout>
