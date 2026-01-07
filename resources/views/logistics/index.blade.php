@extends('layouts.app')

@section('title', 'Data Logistik')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-[#334155]">
            Data Logistik Donasi
        </h1>

        <a href="{{ route('logistics.create') }}"
           class="bg-[#F97316] hover:bg-orange-600
                  text-white px-4 py-2 rounded-lg font-medium transition">
            + Tambah Logistik
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="px-6 py-3 text-left">No</th>
                    <th class="px-6 py-3 text-left">Donatur</th>
                    <th class="px-6 py-3 text-left">Item</th>
                    <th class="px-6 py-3 text-center">Jumlah</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($logistics as $logistic)
                <tr>
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">
                        {{ $logistic->donation->donor_name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 font-medium">
                        {{ $logistic->item_name }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        {{ $logistic->quantity }} {{ $logistic->unit }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="
                            px-3 py-1 rounded-full text-xs font-semibold
                            @if($logistic->status == 'aman') bg-green-100 text-green-700
                            @elseif($logistic->status == 'menipis') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700 @endif
                        ">
                            {{ ucfirst($logistic->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route('logistics.edit', $logistic->id) }}"
                           class="text-blue-600 hover:underline">
                            Edit
                        </a>

                        <form action="{{ route('logistics.destroy', $logistic->id) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus data ini?')"
                                    class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-6 text-center text-slate-500">
                        Belum ada data logistik.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
