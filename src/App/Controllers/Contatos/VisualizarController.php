<?php

namespace App\Controllers\Contatos;

use App\Models\Contato;
use Core\Validacao;

class VisualizarController
{
    public function mostrar()
    {
        $contatos = Contato::all();

        $validacao = Validacao::validar([
            'senha' => ['required'],
        ], request()->all());

        if ($validacao->naoPassou()) {
            return view('contatos/index', compact('contatos'));
        }
        
        if (! password_verify(request()->post('senha'), auth()->senha)) {
            flash()->push('validacoes', ['senha' => ['Senha incorreta!']]);

            return view('contatos/index', compact('contatos'));
        }

        session()->set('mostrar', true);

       return view("contatos/index", compact('contatos'));
    
    }

    public function esconder()
    {
        session()->forget('mostrar');

        return redirect('/contatos');
    }
}