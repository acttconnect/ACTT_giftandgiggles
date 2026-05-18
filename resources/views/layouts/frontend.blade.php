<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AmazeMania | Premium Gifting')</title>
     <link rel="stylesheet" href="{{ asset('/assets/frontend/css/styles.css') }}">
     <link rel="stylesheet" href="{{ asset('/assets/frontend/css/home.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
   
   

    <script src="https://unpkg.com/alpinejs" defer></script>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <style>
                    .scrollbar-hide { 
                -ms-overflow-style: none; 
                scrollbar-width: none; 
            }
            .scrollbar-hide::-webkit-scrollbar { 
                display: none; 
            }
        :root {
            --primary-font: 'Montserrat', sans-serif;
            --rose-accent: #f43f5e; /* Rose-500 */
        }

        body {
            font-family: var(--primary-font);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        /* Custom Premium Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { 
            background: #111827; 
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover { background: var(--rose-accent); }

        /* Smooth Page Transitions */
        .page-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Toast Animation */
        #toast {
            animation: slideIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#f9fafb] text-gray-900">

    @include('components.frontend.header')

    <main class="page-fade-in min-h-[70vh]">
        @yield('content')
    </main>

    @include('components.frontend.cart')
    @if($errors->any() && empty($disableErrorToast))
<div id="error-toast" class="fixed bottom-10 right-10 z-[100] animate-slide-in">
    <div class="bg-gray-900 text-white px-6 py-3.5 rounded-full shadow-2xl border border-red-500/30 flex items-center gap-3">
        <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-exclamation text-white text-sm"></i>
        </div>
        <div class="flex flex-col">
            <span class="text-xs font-bold text-red-400 uppercase tracking-wider">Oops! Error</span>
            <span class="text-[11px] text-gray-200">
                {{ $errors->first() }}
            </span>
        </div>
        <button onclick="document.getElementById('error-toast').remove()" class="ml-4 text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-times text-sm"></i>
        </button>
    </div>
</div>
@endif

@if(session('success'))
<div id="toast" class="fixed bottom-10 right-10 z-[100] animate-slide-in">
    <div class="bg-gray-900 text-white px-6 py-3.5 rounded-full shadow-2xl border border-green-500/30 flex items-center gap-3">
        <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-check text-white text-sm"></i>
        </div>
        <span class="text-[11px] font-bold uppercase tracking-wider text-white">
            {{ session('success') }}
        </span>
        <button onclick="document.getElementById('toast').remove()" class="ml-4 text-gray-400 hover:text-white transition-colors">
            <i class="fas fa-times text-sm"></i>
        </button>
    </div>
</div>
@endif
    @include('components.frontend.footer')


    <script src="{{ asset('/assets/frontend/js/shop.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/header.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/home.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
 


    <script>
        // Auto-hide toast after 4 seconds
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if(toast) {
                toast.style.transition = '0.5s ease';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 500);
            }
        }, 4000);


    



    </script>

    @stack('scripts')
</body>
</html>