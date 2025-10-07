<?php

namespace App\Http\Controllers;

use App\Models\Cocktail;

class CocktailController extends Controller {

    public function list () {
        $cocktails = Cocktail::all();

        
        //standaard php function om iets op het scherm te tonen
        /*
        /var_dump($cocktails);
        */

        /*
        dd($cocktails); //die and dump, stopt de code en toont de inhoud van de variabele
        */

        return view('cocktails', compact('cocktails'));

        /*
        return view('cocktails', [
            'cocktails' => $cocktails
        ]);
        */

    }
}