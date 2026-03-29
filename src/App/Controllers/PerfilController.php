<?php

namespace App\Controllers;

use App\Models\Usuario;
use Core\Validacao;

class PerfilController
{
    public function index()
    {
        return view('perfil/index');
    }

    public function atualizar()
    {
       $validacao = Validacao::validar([
            'nome' => ['required', 'min:2', 'max:255'],
            'email' => ['required', 'email']
        ], request()->all());

        if ($validacao->naoPassou()) {
            redirect('perfil');
        }

        $avatar = $this->uploadAvatar();

        Usuario::update([
            'id' => auth()->id,
            'nome' => request()->post('nome'),
            'email' => request()->post('email'),
            'avatar' => $avatar
        ]);

        flash()->push('mensagem', 'Usuário atualizado com sucesso!');
        redirect('perfil');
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