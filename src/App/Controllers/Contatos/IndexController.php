<?php

namespace App\Controllers\Contatos;

use App\Models\Contato;

class IndexController
{
    public function __invoke()
    {
        
        $search = request()->get('search', null);

        $searchByLetter = request()->get('searchByLetter', null);

        $contatos = Contato::all($search, $searchByLetter);
  
        return view("contatos/index", compact('contatos'));
    }
}