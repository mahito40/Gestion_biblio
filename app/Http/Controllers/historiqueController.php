<?php

namespace App\Http\Controllers;
use App\Models\emprunts;

use Illuminate\Http\Request;

class historiqueController extends Controller
{
    public function mesEmprunts()
    {
        $emprunts = emprunts::where('user_id', auth()->id())
        ->with('livres')
        ->get();
        return view('historique', compact('emprunts'));
    }
}
