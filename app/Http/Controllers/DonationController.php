<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::latest()->get();
        return view('donations.index', compact('donations'));
    }

    public function create()
    {
        return view('donations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'donation_date' => 'required|date',
        ]);

        Donation::create($request->all());

        return redirect()->route('donations.index')
            ->with('success', 'Data donasi berhasil ditambahkan');
    }

    public function edit(Donation $donation)
    {
        return view('donations.edit', compact('donation'));
    }

    public function update(Request $request, Donation $donation)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'donation_date' => 'required|date',
        ]);

        $donation->update($request->all());

        return redirect()->route('donations.index')
            ->with('success', 'Data donasi berhasil diperbarui');
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('donations.index')
            ->with('success', 'Data donasi berhasil dihapus');
    }
}
