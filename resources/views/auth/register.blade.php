<x-layout title="Register - flyn.co">
    <div class="min-h-screen flex items-center justify-center bg-white p-6 font-sans selection:bg-lime-200">
        <div class="w-full max-w-[360px] space-y-8">
            <!-- Simple Header -->
            <div class="space-y-1">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Create account</h1>
                <p class="text-sm text-slate-500">Join flyn.co to manage your team.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="p-3 bg-red-50 border border-red-100 rounded-lg text-xs font-semibold text-red-600">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-bold text-slate-700">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus 
                        class="w-full h-11 px-4 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all" 
                        placeholder="John Doe">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-bold text-slate-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                        class="w-full h-11 px-4 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all" 
                        placeholder="name@example.com">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-bold text-slate-700">Password</label>
                    <input id="password" type="password" name="password" required 
                        class="w-full h-11 px-4 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all" 
                        placeholder="••••••••">
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-bold text-slate-700">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required 
                        class="w-full h-11 px-4 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 outline-none transition-all" 
                        placeholder="••••••••">
                </div>

                <div class="space-y-3 pt-2">
                    <button type="submit" class="w-full h-11 bg-blue-600 text-white text-sm font-bold rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                        Create Account
                    </button>
                    
                    <a href="{{ route('auth.google') }}" class="w-full h-11 flex items-center justify-center gap-3 border border-slate-200 bg-white rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="h-4 w-4" alt="Google">
                        Register with Google
                    </a>
                </div>
            </form>

            <p class="text-center text-xs text-slate-500">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Log in</a>
            </p>
        </div>
    </div>
</x-layout>
