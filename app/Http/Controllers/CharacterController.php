<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index(){
        $characters = Character::orderBy('created_at', 'desc')->get();

        return view('index', compact('characters'));
    }

    public function add(){
        return view('add');
    }

    public function store(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'power' => 'required|string|max:255',
            'universe' => 'required|string|max:255',
        ]);

        Character::create($data);

        return redirect()->route('character.view')->with('success', 'Character created successfully.');
    }

    public function edit(Character $character)
    {
        return view('edit', compact('character'));
    }

    public function update(Request $request, Character $character)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'power' => 'required|string|max:255',
            'universe' => 'required|string|max:255',
        ]);

        $character->update($data);

        return redirect()->route('character.view')->with('success', 'Character updated successfully.');
    }

    public function destroy(Character $character)
    {
        $character->delete();

        return redirect()->route('character.view')->with('success', 'Character deleted successfully.');
    }
}
