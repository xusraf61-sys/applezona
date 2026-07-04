@extends('layouts.app')

@section('title', 'APPLE ZONE | Mahsulotlar')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Sidebar Filter -->
        <div class="w-full md:w-1/4">
            <div class="glass p-6 rounded-2xl sticky top-24">
                <h3 class="text-xl font-semibold mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#D89B00]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filtrlar
                </h3>
                
                <form action="{{ route('products.index') }}" method="GET">
                    <!-- Search -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Qidiruv</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Mahsulot nomi..." class="w-full bg-[#1A1A1A] border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#D89B00] transition">
                    </div>

                    <!-- Category -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Kategoriyalar</label>
                        <div class="space-y-3">
                            @foreach($categories as $category)
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'checked' : '' }} class="form-radio h-5 w-5 text-[#D89B00] border-gray-600 bg-gray-700 focus:ring-[#D89B00] focus:ring-opacity-25">
                                <span class="text-gray-300 group-hover:text-white transition">{{ $category->name }}</span>
                            </label>
                            @endforeach
                            <label class="flex items-center space-x-3 cursor-pointer group mt-2 pt-2 border-t border-white/5">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="form-radio h-5 w-5 text-[#D89B00] border-gray-600 bg-gray-700 focus:ring-[#D89B00] focus:ring-opacity-25">
                                <span class="text-gray-300 group-hover:text-white transition">Barchasi</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#1A1A1A] text-white border border-white/20 px-4 py-3 rounded-xl font-medium hover:bg-[#D89B00] hover:text-black hover:border-transparent transition duration-300">
                        Qo'llash
                    </button>
                    @if(request()->has('category') || request()->has('search'))
                    <a href="{{ route('products.index') }}" class="w-full mt-3 block text-center text-sm text-gray-500 hover:text-white transition">
                        Filtrni tozalash
                    </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="w-full md:w-3/4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Barcha Mahsulotlar</h1>
                <p class="text-gray-400 text-sm">Jami: {{ $products->total() }} ta mahsulot</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <!-- Product Card Reusable Snippet -->
                    <div class="glass rounded-2xl p-4 hover-glow group flex flex-col h-full">
                        <div class="relative aspect-square mb-4 rounded-xl overflow-hidden bg-[#1a1a1a] flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-110 transition duration-500">
                            @else
                                <div class="w-full h-full bg-[#1A1A1A] flex items-center justify-center text-gray-500">Rasm yo'q</div>
                            @endif
                            
                            @if($product->old_price)
                            <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                Chegirma
                            </div>
                            @endif
                        </div>
                        
                        <div class="flex-grow">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-semibold text-white group-hover:text-[#D89B00] transition line-clamp-1"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                            </div>
                            <p class="text-gray-400 text-sm line-clamp-2 mb-4">{{ Str::limit($product->description, 50) }}</p>
                        </div>
                        
                        <div class="mt-auto pt-4 border-t border-white/10 flex items-center justify-between">
                            <div>
                                @if($product->old_price)
                                    <span class="text-gray-500 line-through text-xs">${{ number_format($product->old_price, 2) }}</span>
                                @endif
                                <div class="text-xl font-bold text-white">${{ number_format($product->price, 2) }}</div>
                            </div>
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-10 h-10 rounded-full bg-[#1A1A1A] border border-white/20 flex items-center justify-center text-white hover:bg-[#D89B00] hover:text-black hover:border-transparent transition duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center text-gray-500 glass rounded-2xl">
                        Kechirasiz, so'rovingiz bo'yicha mahsulot topilmadi.
                    </div>
                @endforelse
            </div>
            
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
        
    </div>
</div>
@endsection
