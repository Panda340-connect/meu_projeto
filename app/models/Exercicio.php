<?php

namespace App\Models;

use App\Models\Database;
use PDO;

class Exercicio
{
    public static function all(): array
    {
        $db = Database::connect();
        $sql = "SELECT
                    e.id_exercicio,
                    e.nome,
                    e.id_usuario,
                    u.nome AS nome_usuario,
                    e.descricao,
                    e.frequencia,
                    e.duracao,
                    e.data_exercicio,
                    e.horario
                FROM exercicio e
                LEFT JOIN usuario u ON u.id_usuario = e.id_usuario
                ORDER BY e.id_exercicio DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();
        $sql = "SELECT
                    e.id_exercicio,
                    e.nome,
                    e.id_usuario,
                    u.nome AS nome_usuario,
                    e.descricao,
                    e.frequencia,
                    e.duracao,
                    e.data_exercicio,
                    e.horario
                FROM exercicio e
                LEFT JOIN usuario u ON u.id_usuario = e.id_usuario
                WHERE e.id_exercicio = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        $exercicio = $stmt->fetch(PDO::FETCH_ASSOC);

        return $exercicio ?: null;
    }

    public static function create(array $dados): bool
    {
        $db = Database::connect();
        $stmt = $db->prepare("INSERT INTO exercicio (nome, id_usuario, descricao, frequencia, duracao, data_exercicio, horario) VALUES (?, ?, ?, ?, ?, ?, ?)");

        return $stmt->execute([
            $dados['nome'],
            $dados['id_usuario'],
            $dados['descricao'],
            $dados['frequencia'],
            $dados['duracao'],
            $dados['data_exercicio'],
            $dados['horario'],
        ]);
    }

    public static function update(int $id, array $dados): bool
    {
        $db = Database::connect();
        $stmt = $db->prepare("UPDATE exercicio SET nome = ?, id_usuario = ?, descricao = ?, frequencia = ?, duracao = ?, data_exercicio = ?, horario = ? WHERE id_exercicio = ?");

        return $stmt->execute([
            $dados['nome'],
            $dados['id_usuario'],
            $dados['descricao'],
            $dados['frequencia'],
            $dados['duracao'],
            $dados['data_exercicio'],
            $dados['horario'],
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM exercicio WHERE id_exercicio = ?");

        return $stmt->execute([$id]);
    }
}
