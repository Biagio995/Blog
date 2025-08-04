<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    public function index()
    {   
        $response = Http::get('https://pokeapi.co/api/v2/pokemon?limit=386');
        $data = json_decode($response->body());
        $pokemonList = $data->results;


        // $pokemonList = [];

        // foreach ($pokemons as $pokemon) {
        //     $pokemon->id = explode('/', $pokemon->url)[6];
        //     $pokemonList[] = [
        //         'id' => $pokemon->id,
        //         'name' => $pokemon->name,
        //         'sprite' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$pokemon->id}.png",
        //     ];
        // }
        return view('pokemons.index', ['pokemons' => $pokemonList]);
    }

     public function show($id)
    {
        $pokeResponse = Http::get("https://pokeapi.co/api/v2/pokemon/{$id}");
        $speciesResponse = Http::get("https://pokeapi.co/api/v2/pokemon-species/{$id}");

        $pokemon = json_decode($pokeResponse->body());
        $species = json_decode($speciesResponse->body());

        $flavor = collect($species->flavor_text_entries)
            ->firstWhere('language.name', 'it');

        $description = $flavor->flavor_text ?? 'No description available.';

        return view('pokemons.show', [
            'pokemon' => $pokemon,
            'description' => $description,
        ]);
    }
}