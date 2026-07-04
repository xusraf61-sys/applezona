<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'APPLE ZONE | Premium iPhone & Skuter Market')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(circle at top left, rgba(216,155,0,0.12), transparent 25%),
                radial-gradient(circle at top right, rgba(255,255,255,0.05), transparent 20%),
                linear-gradient(180deg, #070707 0%, #0B0B0B 40%, #111111 100%);
        }

        .glass {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        }

        .hover-glow {
            transition: all 0.35s ease;
        }

        .hover-glow:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(216,155,0,0.12);
            border-color: rgba(216,155,0,0.35);
        }

        .gold-text {
            background: linear-gradient(90deg, #D89B00, #FFD76A, #D89B00);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            animation: shimmerText 4s linear infinite;
        }

        .btn-shine {
            position: relative;
            overflow: hidden;
        }

        .btn-shine::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 80%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255,255,255,0.35),
                transparent
            );
            transform: skewX(-20deg);
            transition: 0.8s;
        }

        .btn-shine:hover::before {
            left: 130%;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0;
            height: 2px;
            background: #D89B00;
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .floating {
            animation: floating 4s ease-in-out infinite;
        }

        .floating-delay {
            animation: floating 5.5s ease-in-out infinite;
        }

        .hero-fade-up {
            animation: fadeUp 1s ease forwards;
            opacity: 0;
        }

        .hero-fade-up-delay-1 {
            animation-delay: 0.2s;
        }

        .hero-fade-up-delay-2 {
            animation-delay: 0.4s;
        }

        .hero-fade-up-delay-3 {
            animation-delay: 0.6s;
        }

        .blob {
            animation: blob 10s infinite ease-in-out;
        }

        .blob-delay {
            animation-delay: 2s;
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .product-image {
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.08) rotate(1deg);
        }

        .badge-pulse {
            animation: pulseSoft 2s infinite;
        }

        .footer-link:hover {
            transform: translateX(6px);
            color: #D89B00;
        }

        .footer-link {
            display: inline-block;
            transition: all 0.3s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-18px);
            }
        }

        @keyframes shimmerText {
            0% {
                background-position: 0% center;
            }
            100% {
                background-position: 200% center;
            }
        }

        @keyframes blob {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(30px, -20px) scale(1.08);
            }
            66% {
                transform: translate(-20px, 15px) scale(0.95);
            }
        }

        @keyframes pulseSoft {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.5);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
            }
        }
    </style>
</head>
<body class="text-white antialiased overflow-x-hidden">

    <!-- Decorative Glow -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#D89B00]/10 blur-[120px] rounded-full"></div>
        <div class="absolute top-[20%] right-0 w-[400px] h-[400px] bg-white/5 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-0 left-[30%] w-[500px] h-[500px] bg-[#D89B00]/5 blur-[140px] rounded-full"></div>
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-black/40 backdrop-blur-xl border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-wider text-white">
                        APPLE<span class="text-[#D89B00]">ZONE</span>
                    </a>
                </div>

                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ route('home') }}" class="nav-link text-gray-300 hover:text-[#D89B00] px-1 py-2 text-sm font-medium">Home</a>
                        <a href="{{ route('products.index', ['category' => 'iphone']) }}" class="nav-link text-gray-300 hover:text-[#D89B00] px-1 py-2 text-sm font-medium">iPhone</a>
                        <a href="{{ route('products.index', ['category' => 'skuter']) }}" class="nav-link text-gray-300 hover:text-[#D89B00] px-1 py-2 text-sm font-medium">Skuterlar</a>
                        <a href="{{ route('about') }}" class="nav-link text-gray-300 hover:text-[#D89B00] px-1 py-2 text-sm font-medium">Biz haqimizda</a>
                        <a href="{{ route('contact') }}" class="nav-link text-gray-300 hover:text-[#D89B00] px-1 py-2 text-sm font-medium">Aloqa</a>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="text-gray-300 hover:text-[#D89B00] relative transition duration-300 hover:scale-110">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>

                        @if(session('cart'))
                            <span class="absolute -top-2 -right-2 bg-[#D89B00] text-black text-xs font-bold px-1.5 py-0.5 rounded-full shadow-lg">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="relative group cursor-pointer">
                            <span class="text-gray-300 hover:text-white px-3 py-2 transition">{{ Auth::user()->first_name }}</span>
                            <div class="absolute right-0 w-48 mt-2 origin-top-right bg-[#161616] border border-white/10 rounded-2xl shadow-2xl hidden group-hover:block overflow-hidden">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-[#D89B00] hover:text-black transition">
                                        Tizimdan chiqish
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white px-3 py-2 text-sm font-medium transition">Login</a>
                        <a href="{{ route('register') }}" class="btn-shine bg-[#D89B00] text-black hover:bg-[#b07f00] px-5 py-2.5 rounded-full text-sm font-semibold transition shadow-[0_0_20px_rgba(216,155,0,0.25)]">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#0d0d0d] border-t border-white/10 py-14 mt-10 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <a href="#" class="text-2xl font-bold tracking-wider text-white">
                    APPLE<span class="text-[#D89B00]">ZONE</span>
                </a>
                <p class="mt-4 text-gray-400 text-sm leading-7">
                    Premium iPhone va Elektr Skuterlar do‘koni. O‘zbekistonda zamonaviy texnologiyalarni qulay va ishonchli tarzda taklif qilamiz.
                </p>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Bo'limlar</h3>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'iphone']) }}" class="footer-link">iPhone</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'skuter']) }}" class="footer-link">Skuterlar</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Mijozlar uchun</h3>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('about') }}" class="footer-link">Biz haqimizda</a></li>
                    <li><a href="#" class="footer-link">Yetkazib berish</a></li>
                    <li><a href="#" class="footer-link">Kafolat</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4">Aloqa</h3>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li>+998 90 123 45 67</li>
                    <li>info@applezone.uz</li>
                    <li>Toshkent shahri, Chilonzor</li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-white/10 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} APPLE ZONE. Barcha huquqlar himoyalangan.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reveals = document.querySelectorAll('.reveal');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, { threshold: 0.15 });

            reveals.forEach((el) => observer.observe(el));
        });
    </script>

    @stack('scripts')
</body>
</html>