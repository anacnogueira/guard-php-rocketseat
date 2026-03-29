<?php

declare(strict_types = 1);

namespace App\Models;

use Core\Database;

class Usuario
{
    public $id;

    public $nome;

    public $email;

    public $senha;
    
    public $avatar;

    public static function update($data)
    {
        $database = new Database(config('database'));             

        $query = "UPDATE usuarios SET
            nome = :nome,
            email = :email,
            avatar = :avatar
            WHERE id = :usuario_id";

        $params = [
            'nome'           => $data['nome'],
            'email'            => $data['email'],
            'avatar'           => $data['avatar'],
            'usuario_id'       => auth()->id,
        ];

        $database->query(
            query: $query,
            params: $params
        );
    }
}
