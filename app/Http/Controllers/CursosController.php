<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;

class CursosController extends Controller
{
    public function create()
    {
        return view('livros.add-curso');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'curso' => 'required|string|max:100',
        ]);

        $nome = trim($dados['curso']);

        Curso::updateOrCreate(
            ['nome' => $nome],
            ['ativo' => true]
        );

        return redirect()->route('livros.create')->with('sucesso', 'Curso adicionado com sucesso!');
    }
}





