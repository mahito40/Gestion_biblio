<?php

namespace App\Http\Controllers;
use App\Models\emprunts;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\retard;

use Illuminate\Http\Request;

class empruntsController extends Controller
{
    public function index()
    {
        $emprunts = emprunts::with(['livres','user'])->get();
        return view('emprunts', compact('emprunts'));
    }

    public function store(Request $request)
    {
         $request->validate([
            'livres_id' => 'bail|required',
            
        ]);
    
        emprunts::create([
            'user_id' => auth()->id(),
            'livres_id' => $request->livres_id,
            'date_emprunt' => now()->toDateString(),
            'date_retour_prevue' => now()->addWeeks(2)->toDateString(),
            'status' => 'en attente',
        ]);
    
        return redirect()->route('catalogue.index')
        ->with( 'success', "demande envoyer avec succes !");
    }
    public function emprunter($id)
    {
        $emprunt = emprunts::findOrFail($id);
        $emprunt->status = 'emprunté';
        $emprunt->date_emprunt = now();
        $emprunt->save();

        return redirect()->route('emprunts.index')
        ->with( 'success', "Le livre a été emprunté avec succès !");
    }
    public function retourner($id)
    {
        $emprunt = emprunts::findOrFail($id);
        $emprunt->status = 'retourné';
        $emprunt->date_retour_effective = now()->toDateString();
        $emprunt->save();

        return redirect()->route('emprunts.index')
        ->with( 'success', "Le livre a été retourné avec succès !");
}
public function destroy($id){
    emprunts::findorfail($id) ->delete();
    return redirect()->route('emprunts.index')
    ->with('success', 'Emprunts supprimer');
}
public function exportPDF()
{
    $emprunts = emprunts::where('status', 'emprunté')
    ->where('date_retour_prevue', '<', now()->toDateString())
    ->with('livres','user')
    ->get();
    $pdf = Pdf::loadView('emprunt-retard', compact('emprunts'));
    return $pdf->download('emprunts_'.now()->format('d-m-Y') . '.pdf');
}

public function envoyerRappel($id)
{
    $emprunt = emprunts::with('user', 'livres')->findOrFail($id);

    // Vérifier s'il est vraiment en retard
    if ($emprunt->date_retour == null && $emprunt->date_retour_prevue < now()) {

        Mail::to($emprunt->user->email)
            ->send(new retard($emprunt));

        return back()->with('success', 'Rappel envoyé avec succès');
    }

    return back()->with('error', 'Ce membre n\'est pas en retard');
}
}