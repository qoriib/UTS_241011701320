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
        $relatedToys = Toy::where('id', '!=', $id)->take(4)->get(); // 4 produk lain
        return view('detail', compact('toy', 'relatedToys'));
    }
}
