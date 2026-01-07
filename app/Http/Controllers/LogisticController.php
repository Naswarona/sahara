<?php

namespace App\Http\Controllers;

use App\Models\Logistic;
use App\Models\Donation;
use Illuminate\Http\Request;

class LogisticController extends Controller
{
    public function index()
    {
        $logistics = Logistic::with('donation')->latest()->get();
        return view('logistics.index', compact('logistics'));
    }

    public function create()
    {
        $donations = Donation::latest()->get();
        return view('logistics.create', compact('donations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'donation_id' => 'required|exists:donations,id',
            'item_name'   => 'required|string|max:255',
            'quantity'    => 'required|integer|min:1',
            'unit'        => 'required|string|max:50',
            'status'      => 'required|in:aman,menipis,kritis',
        ]);

        Logistic::create($request->all());

        return redirect()
            ->route('logistics.index')
            ->with('success', 'Data logistik berhasil ditambahkan');
    }

    public function edit(Logistic $logistic)
{
    $donations = Donation::latest()->get();
    return view('logistics.edit', compact('logistic', 'donations'));
}

public function update(Request $request, Logistic $logistic)
{
    $request->validate([
        'donation_id' => 'required|exists:donations,id',
        'item_name'   => 'required|string|max:255',
        'quantity'    => 'required|integer|min:1',
        'unit'        => 'required|string|max:50',
        'status'      => 'required|in:aman,menipis,kritis',
    ]);

    $logistic->update($request->all());

    return redirect()
        ->route('logistics.index')
        ->with('success', 'Data logistik berhasil diperbarui');
}

}
