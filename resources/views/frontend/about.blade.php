@extends('layouts.app')

@section('title', 'Biz haqimizda | APPLE ZONE')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="glass rounded-3xl p-8 md:p-16 mb-16 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-[#D89B00] rounded-full mix-blend-multiply filter blur-3xl opacity-10"></div>
        <div class="relative z-10 max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Biz haqimizda</h1>
            <p class="text-lg text-gray-300 leading-relaxed mb-8">
                APPLE ZONE - O'zbekistondagi premium iPhone va elektr skuterlar savdosiga ixtisoslashgan yetakchi platforma. Biz mijozlarimizga eng so'nggi zamonaviy texnologiyalarni yuqori sifat kafolati bilan taklif etamiz.
            </p>
            <p class="text-lg text-gray-300 leading-relaxed">
                Tashkil topganimizdan buyon "Mijoz mamnuniyati - eng oliy maqsadimiz" shiori ostida faoliyat yuritib kelmoqdamiz. Premium tajriba faqat qurilmada emas, balki xarid jarayonida ham sezilishi kerak.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="glass p-8 rounded-2xl">
            <div class="text-[#D89B00] text-4xl mb-4 font-bold">01</div>
            <h3 class="text-xl font-bold mb-3">Premium Sifat</h3>
            <p class="text-gray-400">Biz faqat va faqat rasmiy, seriyali va kafolatlangan original mahsulotlarni sotamiz.</p>
        </div>
        <div class="glass p-8 rounded-2xl">
            <div class="text-[#D89B00] text-4xl mb-4 font-bold">02</div>
            <h3 class="text-xl font-bold mb-3">Kafolatlangan Xizmat</h3>
            <p class="text-gray-400">Har bir xarid uchun maxsus kafolat va texnik xizmat ko'rsatish tizimi mavjud.</p>
        </div>
        <div class="glass p-8 rounded-2xl">
            <div class="text-[#D89B00] text-4xl mb-4 font-bold">03</div>
            <h3 class="text-xl font-bold mb-3">Tezkorlik</h3>
            <p class="text-gray-400">Buyurtmangiz O'zbekistonning istalgan nuqtasiga eng tez muddatda yetkazib beriladi.</p>
        </div>
    </div>
</div>
@endsection
