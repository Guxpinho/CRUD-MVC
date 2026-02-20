<?php
require_once __DIR__ . '/../app/config/conexao.php';
class Usuario {

    public function listar() {
        global $pdo;
        return $pdo->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criar($nome, $email) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email) VALUES (:nome, :email)");
        $stmt->execute(['nome' => $nome, 'email' => $email]);
    }

    public function buscar($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function atualizar($id, $nome, $email) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE usuarios SET nome = :nome, email = :email WHERE id = :id");
        return $stmt->execute(['id' => $id, 'nome' => $nome, 'email' => $email]);
    }
    public function excluir($id) {
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}