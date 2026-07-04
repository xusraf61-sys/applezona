@extends('layouts.admin')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="glass w-full max-w-md rounded-3xl p-8 md:p-10 relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-[#D89B00] rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        
        <div class="text-center mb-10 relative z-10">
            <div class="text-2xl font-bold tracking-wider text-white mb-2">APPLE<span class="text-[#D89B00]">ZONE</span> Admin</div>
            <p class="text-gray-400 text-sm">Boshqaruv paneliga kirish</p>
        </div>

        <form action="{{ route('admin.login') }}" method="POST" class="relative z-10">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="admin@applezone.uz">
                </div>
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-400 mb-2">Parol</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input type="password" name="password" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition" placeholder="******">
                </div>
            </div>

            <button type="submit" class="w-full bg-[#D89B00] text-black px-4 py-4 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300 shadow-[0_0_15px_rgba(216,155,0,0.3)]">
                Kirish
            </button>
        </form>
    </div>
</div>
@endsection
