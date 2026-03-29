<?php

declare(strict_types = 1);

namespace App\Models;

use Core\Database;

class Contato
{
    public $id;

    public $usuario_id;

    public $nome;

    public $categoria;

    public $telefone;

    public $email;

    public $avatar;

    public static function all($search = null, $searchByLetter = null)
    {
        $database = new Database(config('database'));
        $query    = 'SELECT * FROM contatos WHERE usuario_id = :usuario_id';
        $params   = ['usuario_id' => auth()->id];

        if ($search) {
            $query .= ' AND nome LIKE :search';
            $params['search'] = '%' . $search . '%';
        }

        if ($searchByLetter) {
            $query .= ' AND nome LIKE :searchByLetter';
            $params['searchByLetter'] = $searchByLetter . '%';
        }

        return $database->query(
            query: $query,
            class: self::class,
            params: $params
        )->fetchAll();
    }

    public static function create($data = [])
    {
        $database = new Database(config('database'));
       
        $database->query(
            query: 'INSERT INTO contatos (
                usuario_id,
                nome,
                categoria,
                telefone,
                email,
                avatar
            ) VALUES (
                :usuario_id,
                :nome,
                :categoria,
                :telefone,
                :email,
                :avatar
            )',
            params: [
                'usuario_id' => auth()->id,
                'nome' => $data['nome'],
                'categoria' => $data['categoria'],
                'telefone' => $data['telefone'],
                'email' => $data['email'],
                'avatar' => $data['avatar']
            ]
        );
    }

    public static function update($data, $id)
    {
        $database = new Database(config('database'));             

        $query = "UPDATE contatos SET
            nome = :nome,
            categoria = :categoria,
            telefone = :telefone,
            email = :email,
            avatar = :avatar
            WHERE id = :id AND usuario_id = :usuario_id";

        $params = [
            'id'               => $id,
            'nome'           => $data['nome'],
            'categoria'        => $data['categoria'],
            'telefone'         => $data['telefone'],
            'email'            => $data['email'],
            'avatar'           => $data['avatar'],
            'usuario_id'       => auth()->id,
        ];

        $database->query(
            query: $query,
            params: $params
        );
    }

    public static function delete($id)
    {
        $database = new Database(config('database'));

        $database->query(
            query: 'DELETE FROM contatos WHERE id = :id AND usuario_id = :usuario_id',
            params: [
                'id'         => $id,
                'usuario_id' => auth()->id,
            ]
        );
    }

    public function telefone()
    {
        if (session()->get('mostrar')) {
            return decrypt($this->telefone);
        }

        return str_repeat('*', rand(10, 30));
    }

    public function email()
    {
        if (session()->get('mostrar')) {
            return decrypt($this->email);
        }

        return str_repeat('*', rand(10, 30));
    }
}
