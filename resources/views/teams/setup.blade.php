<x-layout title="Team Setup - flyn.co">
    <div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Interactive Background Blobs -->
        <div class="absolute top-1/4 -left-32 h-[500px] w-[500px] animate-[spin_8s_linear_infinite] rounded-full bg-blue-500/10 blur-[100px] mix-blend-multiply transition-transform duration-1000 hover:scale-125"></div>
        <div class="absolute bottom-1/4 -right-32 h-[400px] w-[400px] animate-[spin_6s_linear_infinite_reverse] rounded-full bg-lime-400/20 blur-[100px] mix-blend-multiply transition-transform duration-1000 hover:scale-125"></div>
        
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="flex justify-center mb-6">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg">
                    <i class="fa-solid fa-bolt text-lime-400"></i>
                </div>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-slate-900">
                Welcome to flyn.co
            </h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                To access your dashboard, please create a new team or join an existing one.
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-700 border border-red-200">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white py-8 px-4 shadow-xl shadow-slate-200/50 sm:rounded-3xl sm:px-10 border border-slate-200/60">
                
                <!-- Create Team Form -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Create a New Team</h3>
                    <form action="{{ route('team.create') }}" method="POST">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700">Team Name</label>
                            <div class="mt-1">
                                <input id="name" name="name" type="text" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-xl shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="e.g. Acme Agency">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                Create Team
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-8 relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-slate-500 font-medium">Or</span>
                    </div>
                </div>

                <!-- Join Team Form -->
                <div class="mt-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Join an Existing Team</h3>
                    <form action="{{ route('team.join') }}" method="POST">
                        @csrf
                        <div>
                            <label for="invite_code" class="block text-sm font-medium text-slate-700">Invite Code</label>
                            <div class="mt-1">
                                <input id="invite_code" name="invite_code" type="text" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-xl shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="e.g. X7F9P2M1">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-slate-300 rounded-xl shadow-sm text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                Join Team
                            </button>
                        </div>
                    </form>
                </div>

            </div>
            
            <div class="mt-6 text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-slate-500 hover:text-slate-900">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
