<?php

namespace App\Http\Controllers;

use App\Models\Toy;

class ToyController extends Controller
{
    public function index()
    {
        $toys = Toy::all();
        return view('index', compact('toys'));
    }

    public function show($id)
    {
        $toy = Toy::findOrFail($id);
        return view('detail', compact('toy'));
    }
}
