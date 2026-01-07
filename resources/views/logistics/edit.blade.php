@extends('layouts.app')

@section('title', 'Edit Logistik')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold text-[#334155] mb-6">
        Edit Data Logistik
    </h1>

    <form action="{{ route('logistics.update', $logistic->id) }}"
          method="POST"
          class="bg-white p-8 rounded-xl shadow space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">
                Donatur
            </label>
            <select name="donation_id" required
                class="w-full border rounded-lg px-4 py-2">
                @foreach ($donations as $donation)
                    <option value="{{ $donation->id }}"
                        {{ $logistic->donation_id == $donation->id ? 'selected' : '' }}>
                        {{ $donation->donor_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">
                Nama Item Logistik
            </label>
            <input type="text" name="item_name"
                   value="{{ $logistic->item_name }}"
                   required class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">
                    Jumlah
                </label>
                <input type="number" name="quantity"
                       value="{{ $logistic->quantity }}"
                       required class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Satuan
                </label>
                <input type="text" name="unit"
                       value="{{ $logistic->unit }}"
                       required class="w-full border rounded-lg px-4 py-2">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">
                Status Stok
            </label>
            <select name="status" class="w-full border rounded-lg px-4 py-2">
                @foreach (['aman','menipis','kritis'] as $status)
                    <option value="{{ $status }}"
                        {{ $logistic->status == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('logistics.index') }}"
               class="px-4 py-2 rounded-lg border">
                Batal
            </a>
            <button
                class="bg-[#F97316] hover:bg-orange-600
                       text-white px-6 py-2 rounded-lg font-semibold">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
