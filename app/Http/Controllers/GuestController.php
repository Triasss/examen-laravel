<?php

namespace App\Http\Controllers;
use App\Models\Esdeveniments;
use App\Models\Inscription;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $esdeveniments = Esdeveniments::all();
        return view('guest.index', compact('esdeveniments'));
    }

    public function create($id)
    {
        $esdeveniment = Esdeveniments::findOrFail($id);
        return view('guest.create', compact('esdeveniment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'id_esdeveniment' => 'required|exists:esdeveniments,id',
            'fitxer' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        if (Inscription::where('email', $request->email)->where('id_esdeveniment', $request->id_esdeveniment)->exists()) {
            return back()->withErrors(['email' => 'Este email ya está registrado para este evento.']);
        }

        $fitxerPath = null;
        if ($request->hasFile('fitxer')) {
            $file = $request->file('fitxer');
            $extension = $file->getClientOriginalExtension();
            $filename = $request->email . '.' . $request->id_esdeveniment . '.' . $extension;
            $fitxerPath = $file->storeAs('fitxers', $filename, 'public');
        }

        Inscription::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'id_esdeveniment' => $request->id_esdeveniment,
            'fitxer' => $fitxerPath,
        ]);

        return redirect()->route('guest.index')->with('success', 'Inscripción realizada correctamente.');
    }

    public function show(string $id)
    {

    }

    public function edit(string $id)
    {

    }

    public function update(Request $request, string $id)
    {

    }

    public function destroy(string $id)
    {

    }
}
