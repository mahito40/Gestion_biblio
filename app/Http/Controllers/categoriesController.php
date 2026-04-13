<?php

namespace App\Http\Controllers;
use App\Models\categories;
use App\Models\catalogue;

use Illuminate\Http\Request;

class categoriesController extends Controller
{
    public function index()
    {
        $categories = categories::all();
        return view('categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        categories::create(['nom' => $request->nom]);

        return redirect()->route('categories.index')
               ->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function destroy($id)
    {
        categories::findOrFail($id)->delete();

        return redirect()->route('categories.index')
               ->with('success', 'Catégorie supprimée avec succès.' );
    }
}
