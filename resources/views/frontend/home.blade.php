@extends('layouts.app')

@section('title', 'APPLE ZONE | Premium Market')

@section('content')

<!-- Hero Section -->
<section class="relative overflow-hidden pt-16 pb-28 min-h-[88vh] flex items-center">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-20 left-10 w-72 h-72 bg-[#D89B00]/20 rounded-full blur-3xl blob"></div>
        <div class="absolute top-40 right-10 w-72 h-72 bg-white/10 rounded-full blur-3xl blob blob-delay"></div>
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#D89B00]/10 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-14 items-center">
            <div>
                <span class="hero-fade-up hero-fade-up-delay-1 text-[#D89B00] font-semibold tracking-[0.25em] uppercase text-sm mb-5 block">
                    Yangi Kolleksiya 2026
                </span>

                <h1 class="hero-fade-up hero-fade-up-delay-2 text-5xl md:text-7xl lg:text-8xl font-black text-white leading-tight mb-6">
                    APPLE <span class="gold-text">ZONE</span>
                </h1>

                <p class="hero-fade-up hero-fade-up-delay-3 text-lg md:text-xl text-gray-300 mb-10 max-w-xl leading-8">
                    Premium iPhone va Skuterlar dunyosiga xush kelibsiz. Zamonaviy texnologiya, original mahsulot va ishonchli servis bir joyda.
                </p>

                <div class="hero-fade-up hero-fade-up-delay-3 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}"
                       class="btn-shine bg-[#D89B00] text-black px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-black transition duration-300 shadow-[0_0_25px_rgba(216,155,0,0.35)]">
                        Mahsulotlarni ko'rish
                    </a>

                    <a href="{{ route('contact') }}"
                       class="glass text-white px-8 py-4 rounded-full font-semibold hover:bg-white/10 transition duration-300 hover:scale-105">
                        Bog'lanish
                    </a>
                </div>

                <div class="hero-fade-up hero-fade-up-delay-3 mt-12 flex items-center gap-8 text-sm text-gray-400">
                    <div>
                        <span class="block text-2xl font-bold text-white">1000+</span>
                        Mamnun mijozlar
                    </div>
                    <div>
                        <span class="block text-2xl font-bold text-white">1 yil</span>
                        Rasmiy kafolat
                    </div>
                    <div>
                        <span class="block text-2xl font-bold text-white">24/7</span>
                        Qo‘llab-quvvatlash
                    </div>
                </div>
            </div>

            <div class="relative hidden md:block">
                <div class="relative w-full h-[540px] floating">
                    <div class="absolute inset-0 rounded-[2rem] bg-gradient-to-tr from-[#111111] via-[#1b1b1b] to-[#2b2b2b] border border-white/10 shadow-2xl overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#D89B00]/10 via-transparent to-white/5"></div>

                        <div class="absolute top-6 left-6 w-24 h-24 bg-[#D89B00]/20 blur-2xl rounded-full"></div>
                        <div class="absolute bottom-10 right-10 w-32 h-32 bg-white/10 blur-2xl rounded-full"></div>

                        <div class="h-full flex flex-col items-center justify-center text-center px-8">
                            <div class="w-40 h-40 rounded-full border border-[#D89B00]/30 bg-[#111]/80 flex items-center justify-center mb-6 shadow-[0_0_40px_rgba(216,155,0,0.15)] floating-delay">
                                <span class="text-[#D89B00] text-lg font-bold">APPLE ZONE</span>
                            </div>
                            <h3 class="text-3xl font-bold text-white mb-3">Premium Device Showcase</h3>
                            <p class="text-gray-400 max-w-md leading-7">
                                Bu joyga iPhone yoki skuter rasmi qo‘ysangiz sayt juda premium ko‘rinadi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-24 bg-[#101010]/80 border-y border-white/5 reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-[#D89B00] uppercase tracking-[0.3em] text-sm">Afzalliklarimiz</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mt-3 mb-4">Nima uchun aynan biz?</h2>
            <div class="w-24 h-1 bg-[#D89B00] mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="glass p-8 rounded-3xl text-center hover-glow">
                <div class="w-16 h-16 bg-[#D89B00]/20 text-[#D89B00] rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Original Mahsulotlar</h3>
                <p class="text-gray-400 text-sm leading-7">Faqat original va ishonchli mahsulotlarni taqdim etamiz.</p>
            </div>

            <div class="glass p-8 rounded-3xl text-center hover-glow">
                <div class="w-16 h-16 bg-[#D89B00]/20 text-[#D89B00] rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Rasmiy Kafolat</h3>
                <p class="text-gray-400 text-sm leading-7">Har bir mahsulot uchun kafolat va servis kafolati mavjud.</p>
            </div>

            <div class="glass p-8 rounded-3xl text-center hover-glow">
                <div class="w-16 h-16 bg-[#D89B00]/20 text-[#D89B00] rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Tez Yetkazib Berish</h3>
                <p class="text-gray-400 text-sm leading-7">Buyurtmalaringiz O‘zbekiston bo‘ylab tez yetkaziladi.</p>
            </div>

            <div class="glass p-8 rounded-3xl text-center hover-glow">
                <div class="w-16 h-16 bg-[#D89B00]/20 text-[#D89B00] rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Ishonchli Servis</h3>
                <p class="text-gray-400 text-sm leading-7">Mijozlar uchun tezkor va sifatli qo‘llab-quvvatlash xizmati.</p>
            </div>
        </div>
    </div>
</section>

<!-- Popular Products -->
<section class="py-24 reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-6 mb-14">
            <div>
                <span class="text-[#D89B00] uppercase tracking-[0.3em] text-sm">Top mahsulotlar</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mt-3 mb-2">Ommabop Mahsulotlar</h2>
                <p class="text-gray-400">Eng ko‘p sotilayotgan premium qurilmalar</p>
            </div>

            <a href="{{ route('products.index') }}" class="text-[#D89B00] hover:text-white transition flex items-center gap-2 font-medium">
                Barchasini ko'rish
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($popularProducts as $product)
                <div class="product-card glass rounded-3xl p-4 hover-glow group flex flex-col h-full border border-white/10">
                    <div class="relative aspect-square mb-5 rounded-2xl overflow-hidden bg-[#151515] flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="product-image object-cover w-full h-full">
                        @else
                            <div class="w-full h-full bg-[#1A1A1A] flex items-center justify-center text-gray-500">
                                Rasm yo'q
                            </div>
                        @endif

                        @if($product->old_price)
                            <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full badge-pulse">
                                Chegirma
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-60"></div>
                    </div>

                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-2 gap-3">
                            <h3 class="text-lg font-semibold text-white group-hover:text-[#D89B00] transition line-clamp-1">
                                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>

                            <div class="flex items-center text-[#D89B00] text-sm shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <span class="ml-1">{{ $product->rating ?? '5.0' }}</span>
                            </div>
                        </div>

                        <p class="text-gray-400 text-sm line-clamp-2 mb-5 leading-6">
                            {{ $product->description }}
                        </p>
                    </div>

                    <div class="mt-auto pt-4 border-t border-white/10 flex items-center justify-between">
                        <div>
                            @if($product->old_price)
                                <span class="text-gray-500 line-through text-xs">${{ number_format($product->old_price, 2) }}</span>
                            @endif
                            <div class="text-2xl font-bold text-white">${{ number_format($product->price, 2) }}</div>
                        </div>

                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-11 h-11 rounded-full bg-[#1A1A1A] border border-white/20 flex items-center justify-center text-white hover:bg-[#D89B00] hover:text-black hover:border-transparent transition duration-300 hover:scale-110 shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 text-gray-500 glass rounded-3xl">
                    Hozircha mahsulotlar kiritilmagan.
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection