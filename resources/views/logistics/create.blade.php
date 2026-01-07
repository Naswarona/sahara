@extends('layouts.app')

@section('title', 'Tambah Logistik')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold text-[#334155] mb-6">
        Tambah Data Logistik
    </h1>

    <form action="{{ route('logistics.store') }}" method="POST"
          class="bg-white p-8 rounded-xl shadow space-y-6">
        @csrf

        <!-- Donasi -->
        <div>
            <label class="block text-sm font-medium mb-1">
                Donatur
            </label>
            <select name="donation_id" required
                class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Donatur --</option>
                @foreach ($donations as $donation)
                    <option value="{{ $donation->id }}">
                        {{ $donation->donor_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Item -->
        <div>
            <label class="block text-sm font-medium mb-1">
                Nama Item Logistik
            </label>
            <input type="text" name="item_name" required
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        <!-- Quantity & Unit -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">
                    Jumlah
                </label>
                <input type="number" name="quantity" min="1" required
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Satuan
                </label>
                <input type="text" name="unit" placeholder="kg / pcs / box"
                       required class="w-full border rounded-lg px-4 py-2">
            </div>
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium mb-1">
                Status Stok
            </label>
            <select name="status" required
                class="w-full border rounded-lg px-4 py-2">
                <option value="aman">Aman</option>
                <option value="menipis">Menipis</option>
                <option value="kritis">Kritis</option>
            </select>
        </div>

        <!-- Action -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('logistics.index') }}"
               class="px-4 py-2 rounded-lg border">
                Batal
            </a>
            <button
                class="bg-[#F97316] hover:bg-orange-600
                       text-white px-6 py-2 rounded-lg font-semibold">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
