<?php

class Conexao {
    private static $instance;

    public static function getConn() {
        if (!isset(self::$instance)) {
            self::$instance = new \PDO(
                'mysql:host=localhost;dbname=NOME_DO_BANCO;charset=utf8',
                'USUÁRIO_DO_BANCO',
                'SENHA_DO_BANCO'
            );
            self::$instance->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        }
        return self::$instance;
    }
}