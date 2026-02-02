<?php
require_once __DIR__ . '/Database.php';

class Retro
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT r.*, p.name AS project_name, s.name AS sprint_name
            FROM retros r
            LEFT JOIN projects p ON p.id = r.project_id
            LEFT JOIN sprints s ON s.id = r.sprint_id
            ORDER BY r.id DESC
        ");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT r.*, p.name AS project_name, s.name AS sprint_name
            FROM retros r
            LEFT JOIN projects p ON p.id = r.project_id
            LEFT JOIN sprints s ON s.id = r.sprint_id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        $retro = $stmt->fetch();
        return $retro ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO retros (project_id, sprint_id, type, text)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['project_id'],
            $data['sprint_id'] ?? null,
            $data['type'] ?? 'keep',
            $data['text'] ?? '',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE retros
            SET project_id = ?, sprint_id = ?, type = ?, text = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['project_id'],
            $data['sprint_id'] ?? null,
            $data['type'] ?? 'keep',
            $data['text'] ?? '',
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM retros WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
