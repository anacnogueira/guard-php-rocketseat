<?php

namespace App\Controllers\Contatos;

use Core\Validacao;
use App\Models\Contato;

class ExcluirController
{
    public function __invoke()
    {
        $validacao = Validacao::validar([
            'id' => ['required']
        ], request()->all());

        if ($validacao->naoPassou()) {
            redirect('/contatos');
        }
    
        Contato::delete(request()->post('id'));

        flash()->push('mensagem', 'Contato excluído com sucesso!');
        redirect('/contatos');
    }
}