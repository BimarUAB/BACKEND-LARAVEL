<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    /**
     * Devuelve todas las categorías en formato JSON.
     */
    public function index()
    {
        return response()->json(Categoria::all());
    }
}