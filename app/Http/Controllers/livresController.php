<?php

namespace App\Http\Controllers;
use App\Models\livres;
use App\Models\Categories;
use Illuminate\Http\Request;

class livresController extends Controller
{
public function index(Request $request)
{
    $livres = livres::query();

    if ($request->search) {
        $livres->where(function ($query) use ($request) {
            $query->where('titre', 'like', '%' . $request->search . '%')
                  ->orWhere('auteur', 'like', '%' . $request->search . '%');
        });
    }

    $livres = $livres->paginate(10)->withQueryString();

    return view('livres', compact('livres'));
}

    public function create()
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
            'image_couverture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
    
        $imageName = null;
        if ($request->hasFile('image_couverture')) {
            $imagePath = $request->file('image_couverture')->store('images','public');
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

    public function edit($id)
    {
        $livres = livres::findOrFail($id);
        return view('edit', compact('livres'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'bail|required|max:500',
            'auteur' => 'bail|required|max:500',
            'isbn' => 'bail|required|max:500',
            'categories_id' => 'bail|required',
            'exemplaire' => 'bail|required|max:500',
            'annee' => 'nullable',
            'image_couverture' => 'nullable'
        ]);
    
        $livres = livres::findOrFail($id);
        $livres->update([
            'titre' => $request->titre,
            'auteur' => $request->auteur,
            'isbn' => $request->isbn,
            'categories_id' => $request->categories_id,
            'exemplaire' => $request->exemplaire,
            'annee' => $request->annee,
            'image_couverture' => $request->image_couverture
        ]);
    
        return redirect()->route('livres.index')
        ->with('success', "C'est bien modifié !");
    }

    public function destroy($id)
    {
        $livres = livres::findOrFail($id)->delete();
    
        return redirect()->route('livres.index')
        ->with('success', "C'est bien supprimé !");
    }
}
