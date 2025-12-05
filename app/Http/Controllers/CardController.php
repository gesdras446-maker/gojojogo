<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cards = Card::all();

        return view('card.index', compact(['cards']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('card.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:255'],
            'height' => ['required', 'numeric'],
            'weight' => ['required', 'numeric'],
            'strength' => ['required', 'numeric'],
            'sorcery' => ['required', 'numeric'],
            'file' => ['required', 'file', 'mimes:png,jpg,jpeg']
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        $card = new Card();
        $card->name = $request->name;
        $card->height = $request->height;
        $card->weight = $request->weight;
        $card->strength = $request->strength;
        $card->sorcery = $request->sorcery;
        $card->active = true;
        $card->filepath = $path;

        $card->save();

        return redirect()->route('card.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $card = Card::find($id);

        return view('card.create', compact('card'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => ['required', 'max:255'],
            'height' => ['required', 'numeric'],
            'weight' => ['required', 'numeric'],
            'strength' => ['required', 'numeric'],
            'sorcery' => ['required', 'numeric'],
            'file' => ['required', 'file', 'mimes:png,jpg,jpeg']
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        $card = Card::find($id);
        $card->name = $request->name;
        $card->height = $request->height;
        $card->weight = $request->weight;
        $card->strength = $request->strength;
        $card->sorcery = $request->sorcery;
        $card->active = true;
        $card->filepath = $path;

        $card->save();

        return redirect()->route('cards');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $card = Card::find($id);

        /** Apaga o arquivo de imagem da carta do sistema */
        unlink(Storage::disk('public')->path($card->filepath));
        /** Apaga o registro no banco de dados */
        $card->delete();

        return redirect()->route('cards');
    }
}
