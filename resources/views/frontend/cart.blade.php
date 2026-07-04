@extends('layouts.app')

@section('title', 'Savat | APPLE ZONE')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold mb-8">Sizning Savatingiz</h1>

    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-xl mb-8">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl mb-8">
            {{ session('error') }}
        </div>
    @endif

    @if(session('cart') && count(session('cart')) > 0)
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Cart Items -->
            <div class="w-full lg:w-2/3">
                <div class="glass rounded-3xl overflow-hidden">
                    <div class="p-6 md:p-8">
                        @foreach(session('cart') as $id => $details)
                            <div class="flex flex-col sm:flex-row items-center gap-6 py-6 border-b border-white/5 last:border-0 last:pb-0 relative group">
                                <div class="w-24 h-24 bg-[#1A1A1A] rounded-xl flex items-center justify-center p-2 shrink-0">
                                    @if($details['image'])
                                        <img src="{{ Storage::url($details['image']) }}" alt="{{ $details['name'] }}" class="w-full h-full object-contain">
                                    @else
                                        <span class="text-xs text-gray-500">No Img</span>
                                    @endif
                                </div>
                                <div class="flex-grow text-center sm:text-left">
                                    <h3 class="text-lg font-semibold text-white mb-1"><a href="{{ route('products.show', $id) }}">{{ $details['name'] }}</a></h3>
                                    <div class="text-[#D89B00] font-bold">${{ number_format($details['price'], 2) }}</div>
                                </div>
                                
                                <div class="flex items-center gap-4">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center border border-white/20 rounded-lg overflow-hidden shrink-0">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit" name="quantity" value="{{ $details['quantity'] - 1 }}" class="px-3 py-1 text-white hover:bg-white/10 transition">-</button>
                                        <input type="text" readonly value="{{ $details['quantity'] }}" class="w-10 bg-transparent text-center text-sm text-white md:w-12">
                                        <button type="submit" name="quantity" value="{{ $details['quantity'] + 1 }}" class="px-3 py-1 text-white hover:bg-white/10 transition">+</button>
                                    </form>
                                    
                                    <div class="text-lg font-bold w-24 text-right hidden md:block">
                                        ${{ number_format($details['price'] * $details['quantity'], 2) }}
                                    </div>
                                </div>

                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="absolute top-2 right-2 sm:relative sm:top-0 sm:right-0">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button type="submit" class="text-gray-500 hover:text-red-500 p-2 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="w-full lg:w-1/3">
                <div class="glass rounded-3xl p-8 sticky top-24">
                    <h3 class="text-xl font-bold mb-6">Buyurtma Xulosasi</h3>
                    
                    <div class="flex justify-between mb-4 text-gray-400">
                        <span>Mahsulotlar ({{ count(session('cart')) }}X)</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between mb-6 pb-6 border-b border-white/10 text-gray-400">
                        <span>Yetkazib berish</span>
                        <span class="text-green-500">Tekin</span>
                    </div>
                    
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-lg font-semibold">Jami summa:</span>
                        <span class="text-3xl font-bold text-[#D89B00]">${{ number_format($total, 2) }}</span>
                    </div>

                    @auth
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-400 mb-2">Yetkazib berish manzili</label>
                                <textarea name="address" rows="3" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="To'liq manzilingizni kiriting..."></textarea>
                            </div>
                            <button type="submit" class="w-full bg-[#D89B00] text-black px-6 py-4 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300 flex justify-center items-center gap-2">
                                Rasmiylashtirish
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </form>
                    @else
                        <div class="text-center">
                            <p class="text-gray-400 text-sm mb-4">Buyurtma berish uchun tizimga kirishingiz kerak.</p>
                            <a href="{{ route('login') }}" class="block w-full bg-white text-black px-6 py-4 rounded-xl font-bold hover:bg-gray-200 transition duration-300">
                                Tizimga kirish
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    @else
        <div class="glass rounded-3xl p-16 text-center max-w-2xl mx-auto">
            <div class="w-24 h-24 bg-[#D89B00]/10 text-[#D89B00] rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h2 class="text-2xl font-bold mb-4">Savat bo'sh</h2>
            <p class="text-gray-400 mb-8">Siz hali mahsulot qo'shmadingiz. Mahsulotlar sahifasiga o'ting va o'zingizga yoqqan mahsulotlarni xarid qiling.</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-[#D89B00] text-black px-8 py-4 rounded-full font-bold hover:bg-white hover:text-black transition duration-300">
                Xaridni boshlash
            </a>
        </div>
    @endif
</div>
@endsection
