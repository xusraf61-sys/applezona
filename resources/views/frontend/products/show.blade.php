@extends('layouts.app')

@section('title', $product->name . ' | APPLE ZONE')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex mb-8 text-sm text-gray-400" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <a href="{{ route('products.index', ['category' => $product->category->slug ?? '']) }}" class="hover:text-white transition">{{ $product->category->name ?? 'Kategoriya' }}</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-white">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Main Image -->
        <div class="glass rounded-3xl p-8 flex items-center justify-center min-h-[500px]">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-contain drop-shadow-2xl hover:scale-105 transition duration-500">
            @else
                <span class="text-gray-500">Rasm yo'q</span>
            @endif
        </div>

        <!-- Details -->
        <div class="flex flex-col justify-center">
            @if($product->brand)
                <span class="text-[#D89B00] font-semibold tracking-wider uppercase text-sm mb-2">{{ $product->brand }}</span>
            @endif
            <h1 class="text-4xl font-bold text-white mb-4">{{ $product->name }}</h1>
            
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-white/10">
                <div class="flex items-center text-[#D89B00]">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    <span class="ml-2 font-medium">{{ $product->rating ?? '5.0' }}</span>
                </div>
                <span class="text-gray-500">|</span>
                <span class="{{ $product->quantity > 0 ? 'text-green-500' : 'text-red-500' }} font-medium">
                    {{ $product->quantity > 0 ? 'Omborda mavjud' : 'Tugagan' }}
                </span>
            </div>

            <div class="mb-8">
                @if($product->old_price)
                    <span class="text-gray-500 line-through block text-lg">${{ number_format($product->old_price, 2) }}</span>
                @endif
                <div class="text-4xl font-bold text-white">${{ number_format($product->price, 2) }}</div>
            </div>

            <div class="mb-8">
                <h3 class="text-lg font-semibold text-white mb-3">Tavsif</h3>
                <p class="text-gray-400 leading-relaxed">
                    {{ $product->description ?: 'Ushbu mahsulot uchun batafsil tavsif hali kiritilmagan.' }}
                </p>
            </div>

            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-auto">
                @csrf
                <div class="flex items-center gap-4 mb-6">
                    <label class="text-sm font-medium text-gray-400">Soni:</label>
                    <div class="flex items-center border border-white/20 rounded-lg overflow-hidden glass">
                        <button type="button" onclick="this.nextElementSibling.stepDown()" class="px-4 py-2 text-white hover:bg-white/10 transition">-</button>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity > 0 ? $product->quantity : 1 }}" class="w-16 bg-transparent text-center text-white focus:outline-none appearance-none" style="-moz-appearance: textfield;">
                        <button type="button" onclick="this.previousElementSibling.stepUp()" class="px-4 py-2 text-white hover:bg-white/10 transition">+</button>
                    </div>
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" @disabled($product->quantity <= 0) class="flex-1 bg-[#D89B00] text-black px-8 py-4 rounded-xl font-bold hover:bg-white hover:text-black transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        Savatga qo'shish
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Remove arrows from number input */
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
</style>
@endsection
