@extends('layouts.app')

@section('title', 'Ro`yxatdan o`tish | APPLE ZONE')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
    <div class="glass w-full max-w-lg rounded-3xl p-8 md:p-10 relative overflow-hidden">
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-[#D89B00] rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        
        <div class="text-center mb-10 relative z-10">
            <h2 class="text-3xl font-bold mb-2">Yangi akkount ochish</h2>
            <p class="text-gray-400">Ma'lumotlaringizni to'ldiring</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="relative z-10">
            @csrf
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Ism</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="Ism">
                    @error('first_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Familiya</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="Familiya">
                    @error('last_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-400 mb-2">Telefon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="+998 90 123 45 67">
                @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-400 mb-2">Parol</label>
                <input type="password" name="password" required minlength="6" class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="Kamida 6 ta belgi">
                @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full bg-[#D89B00] text-black px-4 py-4 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300 mb-6">
                Davom etish
            </button>

            <div class="text-center text-sm font-medium text-gray-400">
                Akkountingiz bormi? <a href="{{ route('login') }}" class="text-[#D89B00] hover:text-white transition">Tizimga kirish</a>
            </div>
        </form>
    </div>
</div>
@endsection
