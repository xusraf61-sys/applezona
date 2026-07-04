@extends('layouts.app')

@section('title', 'Aloqa | APPLE ZONE')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Biz bilan bog'lanish</h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Savollaringiz bormi yoki yordam kerakmi? Quyidagi shakl orqali bizga xabar yuboring yoki ko'rsatilgan raqamlarga qo'ng'iroq qiling.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Contact Info -->
        <div class="glass rounded-3xl p-8 md:p-12 relative overflow-hidden">
            <h3 class="text-2xl font-bold mb-8 relative z-10">Kontakt Ma'lumotlari</h3>
            
            <div class="space-y-8 relative z-10">
                <div class="flex items-start">
                    <div class="w-12 h-12 bg-[#1A1A1A] rounded-xl flex items-center justify-center text-[#D89B00] shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-sm font-medium text-gray-400 mb-1">Telefon Raqam</h4>
                        <p class="text-lg font-semibold">+998 90 123 45 67</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-12 h-12 bg-[#1A1A1A] rounded-xl flex items-center justify-center text-[#D89B00] shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-sm font-medium text-gray-400 mb-1">Ijtimoiy Tarmoqlar</h4>
                        <div class="flex gap-4 mt-2">
                            <a href="#" class="text-white hover:text-[#D89B00] transition">Telegram</a>
                            <a href="#" class="text-white hover:text-[#D89B00] transition">Instagram</a>
                        </div>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-12 h-12 bg-[#1A1A1A] rounded-xl flex items-center justify-center text-[#D89B00] shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-sm font-medium text-gray-400 mb-1">Manzil</h4>
                        <p class="text-lg font-semibold">Toshkent shahri, Chilonzor tumani</p>
                    </div>
                </div>
            </div>
            
            <div class="absolute bottom-[-50px] right-[-50px] w-64 h-64 bg-[#D89B00] rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        </div>

        <!-- Contact Form -->
        <div class="glass rounded-3xl p-8 md:p-12 relative">
            <h3 class="text-2xl font-bold mb-8">Xabar Yuborish</h3>
            
            @if(session('success'))
                <div class="bg-green-500/20 border border-green-500/50 text-green-400 px-4 py-3 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Ism</label>
                    <input type="text" name="name" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="Ismingizni kiriting">
                    @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Telefon</label>
                    <input type="text" name="phone" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="+998 90 123 45 67">
                    @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Xabar</label>
                    <textarea name="message" required rows="5" class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="Xabaringiz matni..."></textarea>
                    @error('message') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-[#D89B00] text-black px-8 py-4 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300">
                    Yuborish
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
