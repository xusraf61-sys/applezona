@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('admin.products.index') }}" class="w-10 h-10 glass rounded-full flex items-center justify-center hover:bg-white/10 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold">Mahsulotni tahrirlash</h1>
</div>

<div class="glass rounded-2xl p-6 md:p-8 max-w-4xl">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Mahsulot nomi</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition">
                @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Kategoriya</label>
                <select name="category_id" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition appearance-none">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (old('category_id') ?? $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Narxi ($)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition">
                @error('price') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Soni (Omborda)</label>
                <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" required class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition">
                @error('quantity') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-6 flex gap-6">
            @if($product->image)
            <div class="w-32 h-32 bg-[#1A1A1A] rounded-xl flex items-center justify-center overflow-hidden shrink-0">
                <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover">
            </div>
            @endif
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-400 mb-2">Yangi rasm (agar o'zgartirmoqchi bo'lsangiz)</label>
                <input type="file" name="image" accept="image/*" class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#D89B00] file:text-black hover:file:bg-white">
                @error('image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-medium text-gray-400 mb-2">Tavsif</label>
            <textarea name="description" rows="5" class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition">{{ old('description', $product->description) }}</textarea>
            @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-[#D89B00] text-black px-8 py-3 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300">
            Yangilash
        </button>
    </form>
</div>
@endsection
