@extends('layouts.app')

@section('title', 'Data Donasi')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-[#334155]">
            Data Donasi
        </h1>

        <a href="{{ route('donations.create') }}"
           class="bg-[#F97316] hover:bg-orange-600
                  text-white px-5 py-2 rounded-lg font-semibold transition">
            + Tambah Donasi
        </a>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-[#334155] text-white">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Nama Donatur</th>
                    <th class="px-6 py-3">Kontak</th>
                    <th class="px-6 py-3">Tanggal Donasi</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse ($donations as $donation)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 font-medium">
                            {{ $donation->donor_name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $donation->contact }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $donation->donation_date }}
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">

                            <a href="{{ route('donations.edit', $donation->id) }}"
                               class="inline-block px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Edit
                            </a>

                            <form action="{{ route('donations.destroy', $donation->id) }}"
                                  method="POST"
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-slate-500">
                            Belum ada data donasi.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection
