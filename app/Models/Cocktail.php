<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cocktail extends Model {
    public static function getCocktailsArray() {
        return ['Gin Tonic', 'Mojito', 'Martini'];
    }
}