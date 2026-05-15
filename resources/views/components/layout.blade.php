<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'flyn.co - Dashboard' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.tsx'])
        <style>
            body { 
                font-family: 'Plus Jakarta Sans', sans-serif; 
                background-color: #F8FAFC;
                color: #0F172A;
                -webkit-font-smoothing: antialiased;
            }
            .dashboard-container {
                display: flex;
                height: 100vh;
                overflow: hidden;
            }
            .sidebar-invo {
                width: 280px;
                background: #FFFFFF;
                border-right: 1px solid #F1F5F9;
                display: flex;
                flex-direction: column;
                padding: 2.5rem 1.5rem;
                flex-shrink: 0;
            }
            .content-area {
                flex-grow: 1;
                display: flex;
                flex-direction: column;
                overflow-y: auto;
                background: #F8FAFC;
            }
            .top-header {
                height: 90px;
                background: #FFFFFF;
                border-bottom: 1px solid #F1F5F9;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 3.5rem;
                position: sticky;
                top: 0;
                z-index: 50;
            }
            .flyn-card-premium {
                background: #FFFFFF;
                border-radius: 2.5rem;
                padding: 2.5rem;
                border: 1px solid #F1F5F9;
                box-shadow: 0 10px 40px -15px rgba(0, 0, 0, 0.04);
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
            }
            .flyn-card-premium:hover {
                transform: translateY(-8px);
                box-shadow: 0 30px 60px -20px rgba(59, 130, 246, 0.12);
                border-color: #3b82f630;
            }
            .nav-link-flyn {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 1.15rem 1.5rem;
                border-radius: 1.5rem;
                font-size: 0.875rem;
                font-weight: 700;
                color: #64748B;
                transition: all 0.3s ease;
                margin-bottom: 0.5rem;
            }
            .nav-link-flyn:hover {
                color: #2563EB;
                background: #F1F5F9;
            }
            .nav-link-flyn.active {
                background: #2563EB;
                color: #FFFFFF;
                box-shadow: 0 15px 30px -10px rgba(37, 99, 235, 0.4);
            }
            .nav-link-flyn.active i {
                color: #A3E635; /* Lime-400 accent for active icons */
            }
            .search-input-flyn {
                background: #F1F5F9;
                border: 2px solid transparent;
                border-radius: 1.25rem;
                padding: 0.85rem 1rem 0.85rem 3.5rem;
                font-size: 0.875rem;
                font-weight: 600;
                width: 380px;
                outline: none;
                transition: all 0.3s ease;
            }
            .search-input-flyn:focus {
                border-color: #2563EB;
                background: #FFFFFF;
                box-shadow: 0 0 0 5px rgba(37, 99, 235, 0.05);
            }
            .btn-blue-flyn {
                background: #2563EB;
                color: white;
                border-radius: 1.25rem;
                padding: 1rem 2rem;
                font-weight: 800;
                font-size: 0.875rem;
                transition: all 0.3s ease;
                box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.3);
            }
            .btn-blue-flyn:hover {
                transform: translateY(-2px) scale(1.02);
                box-shadow: 0 20px 40px -10px rgba(37, 99, 235, 0.4);
                background: #1D4ED8;
            }
            .lime-glow {
                box-shadow: 0 0 20px rgba(163, 230, 53, 0.3);
            }
        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body class="bg-slate-50 text-slate-900 selection:bg-blue-50 selection:text-blue-700 font-sans antialiased overflow-x-hidden">
        <x-loader />
        
        @if(Request::is('dashboard*') || Request::is('dashboard/*') || Request::is('profile*'))
            <!-- Subtle Brand Hint (Ample Minimalist) -->
            <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
                <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(circle at 1px 1px, black 1px, transparent 0); background-size: 32px 32px;"></div>
                <div class="absolute -top-[10%] -right-[10%] h-[40%] w-[40%] bg-blue-600/[0.03] blur-[120px] rounded-full"></div>
            </div>

            <div class="flex min-h-screen relative z-10">
                <x-dashboard-navigation :pendingLeave="$pendingLeave ?? 0" />
                
                <div class="flex-1 flex flex-col min-w-0">
                    @stack('dashboard-header')
                    
                    <main class="flex-1 p-3 pb-24 md:p-6 md:pb-28 lg:p-8 lg:pb-8">
                        <div class="max-w-7xl mx-auto">
                            {{ $slot }}
                        </div>
                    </main>
                </div>
            </div>
        @else
            {{ $slot }}
        @endif

        @if(session('success'))
            <div id="toast-success" class="fixed bottom-10 right-10 z-[100] flex items-center w-full max-w-xs p-4 text-slate-500 bg-white rounded-2xl shadow-2xl border border-slate-100 transition-all duration-500 transform translate-y-20 opacity-0" role="alert">
                <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-emerald-500 bg-emerald-50 rounded-xl">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="ml-3 text-sm font-bold text-slate-900">{{ session('success') }}</div>
            </div>
            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast-success');
                    toast.classList.remove('translate-y-20', 'opacity-0');
                    setTimeout(() => {
                        toast.classList.add('translate-y-20', 'opacity-0');
                    }, 3000);
                }, 100);
            </script>
        @endif
    </body>
</html>
