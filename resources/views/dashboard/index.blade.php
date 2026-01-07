@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- HERO -->
<section class="relative h-[85vh] bg-cover bg-center"
    style="background-image: url('{{ asset('background.jpg') }}')">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-[#334155]/80"></div>

    <div class="relative z-10 flex items-center justify-center h-full">
        <div class="text-center text-white max-w-3xl px-6">

            <h1 class="text-5xl font-bold mb-6 tracking-wide">
                Sistem Donasi Logistik SAHARA
            </h1>

            <p class="text-lg text-slate-200 mb-8 leading-relaxed">
                Platform untuk
                <span class="text-[#FDE68A] font-semibold">
                    pencatatan, pengelolaan, dan pemantauan
                </span>
                donasi logistik agar penyaluran bantuan
                <span class="text-[#F97316] font-semibold">
                    efektif, tepat sasaran, dan transparan.
                </span>
            </p>

            <a href="{{ route('donations.index') }}"
               class="inline-block bg-[#F97316] hover:bg-orange-600
                      px-8 py-3 rounded-xl font-semibold shadow-lg transition">
                Kelola Donasi
            </a>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- Total Donasi -->
    <div class="bg-white p-8 rounded-2xl shadow text-center">
        <p class="text-sm text-slate-500 mb-2">
            Total Donasi
        </p>
        <h3 class="text-4xl font-bold text-[#334155]">
            {{ $totalDonations }}
        </h3>
    </div>

    <!-- Total Logistik -->
    <div class="bg-[#FDE68A] p-8 rounded-2xl shadow text-center">
        <p class="text-sm text-slate-700 mb-2">
            Total Item Logistik
        </p>
        <h3 class="text-4xl font-bold text-[#334155]">
            {{ $totalLogistics }}
        </h3>
    </div>

    <!-- Logistik Kritis -->
    <div class="bg-[#DC2626] p-8 rounded-2xl shadow text-center text-white">
        <p class="text-sm mb-2">
            Logistik Stok Kritis
        </p>
        <h3 class="text-4xl font-bold">
            {{ $criticalLogistics }}
        </h3>
    </div>

</section>

@endsection
