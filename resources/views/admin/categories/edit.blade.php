@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('admin.categories.index') }}" class="w-10 h-10 glass rounded-full flex items-center justify-center hover:bg-white/10 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold">Kategoriyani tahrirlash</h1>
</div>

<div class="glass rounded-2xl p-6 md:p-8 max-w-3xl">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-400 mb-2">Kategoriya nomi</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition">
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-[#D89B00] text-black px-6 py-3 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300">
            Saqlash
        </button>
    </form>
</div>
@endsection
