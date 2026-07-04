@extends('layouts.admin')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-2xl font-bold">Mahsulotlar</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-[#D89B00] text-black px-4 py-2 rounded-lg font-semibold hover:bg-white transition flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Yangi Mahsulot
    </a>
</div>

<div class="glass rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-300">
            <thead class="bg-[#1A1A1A] text-xs uppercase text-gray-400 border-b border-white/10">
                <tr>
                    <th class="px-6 py-4 font-medium w-16">Rasm</th>
                    <th class="px-6 py-4 font-medium">Nomi</th>
                    <th class="px-6 py-4 font-medium">Kategoriya</th>
                    <th class="px-6 py-4 font-medium">Narxi</th>
                    <th class="px-6 py-4 font-medium">Soni</th>
                    <th class="px-6 py-4 font-medium text-right">Amallar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-white/5 hover:bg-white/5 transition">
                    <td class="px-6 py-4">
                        <div class="w-12 h-12 bg-[#1A1A1A] rounded flex items-center justify-center overflow-hidden">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-[10px] text-gray-500">No img</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 font-medium text-white">{{ $product->name }}</td>
                    <td class="px-6 py-4 text-gray-400">{{ $product->category->name ?? 'Noma`lum' }}</td>
                    <td class="px-6 py-4 font-semibold text-[#D89B00]">${{ number_format($product->price, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="{{ $product->quantity > 0 ? 'text-green-500' : 'text-red-500' }}">{{ $product->quantity }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-400 hover:text-blue-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Rostan ham o\'chirmoqchimisiz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Mahsulotlar mavjud emas
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-white/10">
        {{ $products->links() }}
    </div>
</div>
@endsection
