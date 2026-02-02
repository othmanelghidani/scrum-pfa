<?php
require_once __DIR__ . '/Database.php';

class Sprint
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT s.*, p.name AS project_name
            FROM sprints s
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
            FROM sprints s
            LEFT JOIN projects p ON p.id = s.project_id
            WHERE s.id = ?
        ");
        $stmt->execute([$id]);
        $sprint = $stmt->fetch();
        return $sprint ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO sprints (project_id, name, start_date, end_date, status)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['project_id'],
            $data['name'],
            $data['start_date'] ?? null,
            $data['end_date'] ?? null,
            $data['status'] ?? 'planned',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE sprints
            SET project_id = ?, name = ?, start_date = ?, end_date = ?, status = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['project_id'],
            $data['name'],
            $data['start_date'] ?? null,
            $data['end_date'] ?? null,
            $data['status'] ?? 'planned',
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM sprints WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
