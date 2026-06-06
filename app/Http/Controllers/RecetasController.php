<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecetasController extends Controller
{
    public function index()
    {
        $chefs = Chef::all();
        $recipes = Recipe::all();
        
        return view('recetas.index', [
            'chefs' => $chefs,
            'recipes' => $recipes,
        ]);
    }

    public function chefRecetas()
    {
        $chefs = Chef::with('recipes')->get();
        $totalRecetas = Recipe::count();
        
        return view('recetas.simple', [
            'chefs' => $chefs,
            'totalRecetas' => $totalRecetas,
        ]);
    }

    public function recipes()
    {
        $recipes = Recipe::with('chef')->get();

        return view('recipes.index', [
            'recipes' => $recipes,
        ]);
    }
}
