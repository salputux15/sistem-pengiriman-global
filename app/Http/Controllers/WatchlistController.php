<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use App\Models\Country;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index()
    {
        $watchlists = Watchlist::with('country')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        $countries = Country::orderBy('name')->get();
            
        return view('watchlist.index', compact('watchlists', 'countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_code' => 'required|exists:countries,code',
            'notes' => 'nullable|string'
        ]);

        // Cek apakah sudah ada di watchlist user ini
        $exists = Watchlist::where('user_id', auth()->id())
            ->where('country_code', $request->country_code)
            ->exists();
            
        if ($exists) {
            return redirect()->back()->with('error', 'Negara ini sudah ada di daftar pantauan Anda.');
        }

        Watchlist::create([
            'user_id' => auth()->id(),
            'country_code' => $request->country_code,
            'notes' => $request->notes,
        ]);

        return redirect()->route('watchlist.index')->with('success', 'Negara berhasil ditambahkan ke pantauan.');
    }

    public function update(Request $request, Watchlist $watchlist)
    {
        if ($watchlist->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'notes' => 'nullable|string'
        ]);

        $watchlist->update([
            'notes' => $request->notes
        ]);

        return redirect()->route('watchlist.index')->with('success', 'Catatan pantauan berhasil diperbarui.');
    }

    public function destroy(Watchlist $watchlist)
    {
        if ($watchlist->user_id !== auth()->id()) {
            abort(403);
        }

        $watchlist->delete();
        
        return redirect()->route('watchlist.index')->with('success', 'Negara dihapus dari pantauan.');
    }
}
