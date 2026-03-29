<?php

namespace App\Controllers\Contatos;

use Core\Validacao;
use App\Models\Contato;

class CadastrarController
{
    public function __invoke()
    { 
        $validacao = Validacao::validar([
            'nome' => ['required', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefone' => ['required', 'min:7', 'max:14'],
        ], request()->all());

        if ($validacao->naoPassou()) {
           $contatos = Contato::all();

           return view("contatos/index", compact('contatos'));
        }      

        if (request()->file('avatar.name')) {
             $this->uploadAvatar();
        }
       
        $avatar = $this->uploadAvatar();
        
        Contato::create([
            'nome' => request()->post('nome'),
            'categoria' => request()->post('categoria'),
            'telefone' => encrypt(request()->post('telefone')),
            'email' => encrypt(request()->post('email')),
            'avatar' => $avatar
        ]);

        flash()->push('mensagem', 'Contato criado com sucesso!');
        redirect('/contatos');
        
    }

    private function uploadAvatar()
    {
        $dir = "images/";
        $novoNome = str_replace(" ", "-", request()->post('nome'));
        $extensao = pathinfo(request()->file("avatar.name"), PATHINFO_EXTENSION);
        $avatar = "$dir$novoNome.$extensao";

        move_uploaded_file(request()->file('avatar.tmp_name'), dirname(__DIR__, 3) .  "/public/$avatar");

        return $avatar;
    }
}
  