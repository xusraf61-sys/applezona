@extends('layouts.admin')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
    <h1 class="text-2xl font-bold">Asosiy Qism (Dashboard)</h1>
    <div class="text-gray-400 text-sm mt-2 sm:mt-0">Bugun: {{ date('d F, Y') }}</div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="glass p-6 rounded-2xl flex items-center hover:-translate-y-1 transition duration-300">
        <div class="w-14 h-14 bg-blue-500/10 text-blue-500 rounded-full flex items-center justify-center shrink-0">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
        </div>
        <div class="ml-4">
            <h3 class="text-gray-400 text-sm font-medium mb-1">Jami Mahsulotlar</h3>
            <div class="text-3xl font-bold text-white">{{ $productsCount }}</div>
        </div>
    </div>

    <div class="glass p-6 rounded-2xl flex items-center hover:-translate-y-1 transition duration-300">
        <div class="w-14 h-14 bg-green-500/10 text-green-500 rounded-full flex items-center justify-center shrink-0">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        </div>
        <div class="ml-4">
            <h3 class="text-gray-400 text-sm font-medium mb-1">Buyurtmalar</h3>
            <div class="text-3xl font-bold text-white">{{ $ordersCount }}</div>
        </div>
    </div>

    <div class="glass p-6 rounded-2xl flex items-center hover:-translate-y-1 transition duration-300">
        <div class="w-14 h-14 bg-purple-500/10 text-purple-500 rounded-full flex items-center justify-center shrink-0">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>
        <div class="ml-4">
            <h3 class="text-gray-400 text-sm font-medium mb-1">Mijozlar</h3>
            <div class="text-3xl font-bold text-white">{{ $usersCount }}</div>
        </div>
    </div>
</div>

<div class="glass rounded-2xl overflow-hidden">
    <div class="p-6 border-b border-white/10 flex justify-between items-center">
        <h2 class="text-lg font-bold">So'nggi buyurtmalar</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-300">
            <thead class="bg-[#1A1A1A] text-xs uppercase text-gray-400 border-b border-white/10">
                <tr>
                    <th class="px-6 py-4 font-medium">ID</th>
                    <th class="px-6 py-4 font-medium">Mijoz</th>
                    <th class="px-6 py-4 font-medium">Telefon</th>
                    <th class="px-6 py-4 font-medium">Summa</th>
                    <th class="px-6 py-4 font-medium">Status</th>
                    <th class="px-6 py-4 font-medium">Sana</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr class="border-b border-white/5 hover:bg-white/5 transition">
                    <td class="px-6 py-4 font-medium">#{{ $order->id }}</td>
                    <td class="px-6 py-4">{{ $order->full_name }}</td>
                    <td class="px-6 py-4">{{ $order->phone }}</td>
                    <td class="px-6 py-4 text-[#D89B00] font-semibold">${{ number_format($order->total_price, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded bg-yellow-500/20 text-yellow-500 text-xs font-bold">{{ $order->status }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-500 border-none">{{ $order->created_at->format('d M, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        Buyurtmalar mavjud emas
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
