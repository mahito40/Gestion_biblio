<?php

namespace App\Http\Controllers;
use App\Models\catalogue;
use App\Models\livres;

use Illuminate\Http\Request;

class catalogueController extends Controller
{
    public function index()
    {
        $livres = \App\Models\livres::paginate(10);
        return view('catalogue', compact('livres'));
    }
}
