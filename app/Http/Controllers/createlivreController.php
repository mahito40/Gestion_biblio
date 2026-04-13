<?php

namespace App\Http\Controllers;
use App\Models\livres;

use Illuminate\Http\Request;

class createlivresController extends Controller
{
    public function index()
    {
        return view('createlivres');
    }

   public function store(Request $request)
    {
         $request->validate([
            'titre' => 'bail|required|max:500',
            'auteur' => 'bail|required|max:500',
            'isbn' => 'bail|required|max:500',
            'categories_id' => 'bail|required',
            'exemplaire' => 'bail|required|max:500',
            'annee' => 'nullable',
            'image_couverture' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);
         $imageName = null;
         if ($request->hasFile('image_couverture')) {
            $imagePath = $request->file('image_couverture')->store('public/images');
            $imageName = basename($imagePath);
            $request->merge(['image_couverture' => $imageName]);
        }
    
        livres::create([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'isbn' => $request->isbn,
            'categories_id' => $request->categories_id,
            'exemplaire' => $request->exemplaire,
            'annee' => $request->annee,
            'image_couverture' => $imageName
        ]);
    
        return redirect()->route('livres.index')
        ->with('success', "C'est bien enregistré !");
    }

}
