<?php

namespace App\Http\Controllers;

use App\Models\Reference;
use Illuminate\Http\Request;

class ReferenceController extends Controller
{
    //
    public function index()
    {
        $reference = Reference::first();
        return view('reference.index', compact('reference'));
    }

    public function update(Request $request)
    {
        try {
            Reference::where('id', 1)->update([
                'support' => $request->support,
                'confidence' => $request->confidence,
            ]);

            return redirect()->back()->with('success', 'Referensi berhasil diupdate');
        } catch (\Throwable $th) {
            return redirect()->back()->with('info', 'Referensi gagal diupdate');
        }
    }
}
