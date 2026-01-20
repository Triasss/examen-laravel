<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->get('busqueda', '');
        $inscriptions = Inscription::with('esdeveniments');
        
        if ($busqueda) {
            $inscriptions = $inscriptions->whereHas('esdeveniments', function($q) use ($busqueda) {
                $q->where('nom', 'LIKE', "%{$busqueda}%")
                ->orWhere('created_at', 'LIKE', "%{$busqueda}%");
            });
        }
        
        $inscriptions = $inscriptions->get();
        
        return view('admin.index', compact('inscriptions', 'busqueda'));
    }

    public function create()
    {
    }

    public function store(Request $request)
    {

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
