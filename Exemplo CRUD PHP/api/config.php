<?php

define('BANCO_HOST', '127.0.0.1');
define('BANCO_NOME', 'todo_app');
define('BANCO_USUARIO', 'root');
define('BANCO_SENHA', 'root');

function obterConexao(): PDO
{
    static $conexao = null;

    if ($conexao === null) {
        $dsn = 'mysql:host=' . BANCO_HOST . ';dbname=' . BANCO_NOME . ';charset=utf8mb4';

        $opcoes = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        $conexao = new PDO($dsn, BANCO_USUARIO, BANCO_SENHA, $opcoes);
    }

    return $conexao;
}
