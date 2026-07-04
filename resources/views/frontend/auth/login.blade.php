@extends('layouts.app')

@section('title', 'Tizimga kirish | APPLE ZONE')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
    <div class="glass w-full max-w-md rounded-3xl p-8 md:p-10 relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-[#D89B00] rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        
        <div class="text-center mb-10 relative z-10">
            <h2 class="text-3xl font-bold mb-2">Xush kelibsiz</h2>
            <p class="text-gray-400">Tizimga kirish uchun malumotlarni kiriting</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="relative z-10">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-400 mb-2">Telefon</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="Raqamni kiriting">
                </div>
                @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-400 mb-2">Parol</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input type="password" name="password" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="Parol">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#D89B00] text-black px-4 py-4 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300 mb-6">
                Kirish
            </button>

            <div class="text-center text-sm font-medium text-gray-400">
                Akkountingiz yo'qmi? <a href="{{ route('register') }}" class="text-[#D89B00] hover:text-white transition">Ro'yxatdan o'tish</a>
            </div>
        </form>
    </div>
</div>
@endsection
