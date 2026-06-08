<?php

require_once __DIR__ . '/../config/Conexao.php';
require_once __DIR__ . '/../model/Filme.php';

class FilmeDAO {
    private $conn;

    public function __construct() {
        $this->conn = Conexao::getConn();
    }

    public function salvar(Filme $filme) {
        $stmt = $this->conn->prepare("INSERT INTO filmes (nome) VALUES (?)");
        $stmt->execute([$filme->getNome()]);
        $filme->setId($this->conn->lastInsertId());
        return $filme;
    }

    public function listar() {
        $stmt = $this->conn->query("SELECT * FROM filmes");
        $filmes = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $p = new Filme($row['nome']);
            $p->setId($row['id']);
            $filmes[] = $p;
        }
        return $filmes;
    }

    public function buscarPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM filmes WHERE id = ?");
        $stmt->execute([$id]);
        if ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $p = new Filme($row['nome']);
            $p->setId($row['id']);
            return $p;
        }
        return null;
    }

    public function atualizar(Filme $filme) {
        $stmt = $this->conn->prepare("UPDATE filmes SET nome = ? WHERE id = ?");
        $stmt->execute([$filme->getNome(), $filme->getId()]);
    }

    public function deletar($id) {
        $stmt = $this->conn->prepare("DELETE FROM filmes WHERE id = ?");
        $stmt->execute([$id]);
    }
}