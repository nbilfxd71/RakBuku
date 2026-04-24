<?php

namespace App\Http\Controllers;

use App\Models\FineSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FineSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show fine setting
     */
    public function show()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak');
        }

        $fineSetting = FineSetting::getDefault();
        return view('fine-settings.show', ['fineSetting' => $fineSetting]);
    }

    /**
     * Update fine setting
     */
    public function update(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak');
        }

        $validated = $request->validate([
            'fine_per_day' => 'required|integer|min:1000',
            'max_fine' => 'required|integer|min:5000',
        ]);

        $fineSetting = FineSetting::getDefault();
        $fineSetting->update($validated);

        return back()->with('success', 'Konfigurasi denda berhasil diperbarui');
    }
}
