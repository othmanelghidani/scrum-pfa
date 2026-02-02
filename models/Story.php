<?php
require_once __DIR__ . '/Database.php';

class Story
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT s.*, p.name AS project_name
            FROM stories s
            LEFT JOIN projects p ON p.id = s.project_id
            ORDER BY s.id DESC
        ");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT s.*, p.name AS project_name
            FROM stories s
            LEFT JOIN projects p ON p.id = s.project_id
            WHERE s.id = ?
        ");
        $stmt->execute([$id]);
        $story = $stmt->fetch();
        return $story ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO stories (project_id, title, description, status, points)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['project_id'],
            $data['title'],
            $data['description'] ?? '',
            $data['status'] ?? 'ready',
            $data['points'] ?? 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE stories
            SET project_id = ?, title = ?, description = ?, status = ?, points = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['project_id'],
            $data['title'],
            $data['description'] ?? '',
            $data['status'] ?? 'ready',
            $data['points'] ?? 0,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM stories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
