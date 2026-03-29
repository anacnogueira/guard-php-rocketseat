<?php

namespace App\Controllers\Contatos;

use Core\Validacao;
use App\Models\Contato;
class AtualizarController
{
    public function __invoke()
    {
       $validacao = Validacao::validar([
            'id' => ['required'],
            'nome' => ['required', 'min:3', 'max:255'],
            'telefone' => ['required', 'min:7', 'max:14'],
            'email' => ['required', 'email']
        ], request()->all());

        if ($validacao->naoPassou()) {
            redirect('/contatos');
        }

        $avatar = $this->uploadAvatar();        

        Contato::update([
            'nome' => request()->post('nome'),
            'categoria' => request()->post('categoria'),
            'telefone' => encrypt(request()->post('telefone')),
            'email' => encrypt(request()->post('email')),
            'avatar' => $avatar
        ], request()->post('id'));

        flash()->push('mensagem', 'Contato atualizado com sucesso!');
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