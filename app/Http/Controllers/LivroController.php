<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livro;

class LivroController extends Controller
{
    public function index () 
    {
        $livros = Livro::all();
        return view('livros.index', compact('livros'));
    }

    public function store (Request $request)
    {
        Livro::create($request->only(['titulo', 'autor', 'ano']));
        return redirect('/livros');
    }

}
