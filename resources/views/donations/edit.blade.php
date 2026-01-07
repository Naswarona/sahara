@extends('layouts.app')

@section('title', 'Edit Donasi')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold text-[#334155] mb-8">
        Edit Donasi
    </h1>

    <!-- Error Validation -->
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('donations.update', $donation->id) }}"
          method="POST"
          class="bg-white p-8 rounded-2xl shadow space-y-6">
        @csrf
        @method('PUT')

        <!-- Nama Donatur -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">
                Nama Donatur
            </label>
            <input type="text" name="donor_name"
                   value="{{ old('donor_name', $donation->donor_name) }}"
                   class="w-full rounded-lg border-slate-300
                          focus:border-[#F97316] focus:ring-[#F97316]"
                   required>
        </div>

        <!-- Kontak -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">
                Kontak
            </label>
            <input type="text" name="contact"
                   value="{{ old('contact', $donation->contact) }}"
                   class="w-full rounded-lg border-slate-300
                          focus:border-[#F97316] focus:ring-[#F97316]"
                   required>
        </div>

        <!-- Tanggal Donasi -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">
                Tanggal Donasi
            </label>
            <input type="date" name="donation_date"
                   value="{{ old('donation_date', $donation->donation_date) }}"
                   class="w-full rounded-lg border-slate-300
                          focus:border-[#F97316] focus:ring-[#F97316]"
                   required>
        </div>

        <!-- Action -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('donations.index') }}"
               class="px-5 py-2 rounded-lg border border-slate-300
                      text-slate-600 hover:bg-slate-100 transition">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-2 rounded-lg bg-[#F97316]
                           text-white font-semibold hover:bg-orange-600 transition">
                Update
            </button>
        </div>

    </form>

</div>

@endsection
