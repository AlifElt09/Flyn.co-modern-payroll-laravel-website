<!-- Full Screen Loader -->
<div id="page-loader" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-50 transition-all duration-700 ease-in-out overflow-hidden">
    <!-- Gradient Balls in corners -->
    <div class="absolute -top-32 -left-32 h-96 w-96 animate-[spin_8s_linear_infinite] rounded-full bg-blue-500/20 blur-[80px]"></div>
    <div class="absolute -bottom-32 -right-32 h-96 w-96 animate-[spin_6s_linear_infinite_reverse] rounded-full bg-lime-400/20 blur-[80px]"></div>
    
    <div class="relative flex flex-col items-center justify-center">
        <!-- Logo -->
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
            </div>
            <span class="text-4xl font-extrabold tracking-tight text-slate-900">flyn<span class="text-blue-600">.co</span></span>
        </div>
        
        <!-- Loading Bar -->
        <div class="mt-8 h-1.5 w-56 overflow-hidden rounded-full bg-slate-200">
            <div class="h-full w-full origin-left animate-[scale-x_1.5s_ease-in-out_infinite] bg-gradient-to-r from-blue-600 to-lime-400 rounded-full"></div>
        </div>
    </div>
</div>

<style>
    @keyframes scale-x {
        0% { transform: scaleX(0); transform-origin: left; }
        50% { transform: scaleX(1); transform-origin: left; }
        50.1% { transform: scaleX(1); transform-origin: right; }
        100% { transform: scaleX(0); transform-origin: right; }
    }
    
    /* Reveal animation for page content */
    .page-content-hidden {
        opacity: 0;
    }
    .page-content-visible {
        opacity: 1;
        transition: opacity 0.8s ease-out;
    }
</style>

<script>
    // Hide loader when page is fully loaded
    window.addEventListener('load', function() {
        const loader = document.getElementById('page-loader');
        const content = document.getElementById('main-wrapper');
        
        // Add a slight delay for aesthetic purposes
        setTimeout(() => {
            loader.style.opacity = '0';
            loader.style.visibility = 'hidden';
            
            if(content) {
                content.classList.remove('page-content-hidden');
                content.classList.add('page-content-visible');
            }
        }, 500); // 500ms delay to let user see the cool loader
    });
</script>
