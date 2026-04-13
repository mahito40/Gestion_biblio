<?php

namespace App\Http\Controllers;
use App\Models\user;

use Illuminate\Http\Request;

class userController extends Controller
{
    public function index ()
    {
        $user = user::all();
        return view('user', compact('user'));
    }
    public function store(Request $request)
    {        
        $request->validate([
            'name' => 'bail|required',
            'email' => 'bail|required',
        ]);
    
        emprunts::create([
            'name' => $request->name,
            'email' => $request->email,
        ]);
    
        return ;/* redirect()->route('emprunts.index')
        ->with('success', "C'est bien enregistré !");*/
    }
}
