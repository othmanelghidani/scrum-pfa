<?php
require_once __DIR__ . '/Database.php';

class Task
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT t.*,
                   p.name AS project_name,
                   s.name AS sprint_name,
                   u.full_name AS assignee_name
            FROM tasks t
            LEFT JOIN projects p ON p.id = t.project_id
            LEFT JOIN sprints s ON s.id = t.sprint_id
            LEFT JOIN users u ON u.id = t.assignee_id
            ORDER BY t.id DESC
        ");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT t.*,
                   p.name AS project_name,
                   s.name AS sprint_name,
                   u.full_name AS assignee_name
            FROM tasks t
            LEFT JOIN projects p ON p.id = t.project_id
            LEFT JOIN sprints s ON s.id = t.sprint_id
            LEFT JOIN users u ON u.id = t.assignee_id
            WHERE t.id = ?
        ");
        $stmt->execute([$id]);
        $task = $stmt->fetch();
        return $task ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO tasks (project_id, sprint_id, story_id, title, description, status, assignee_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['project_id'],
            $data['sprint_id'] ?? null,
            $data['story_id'] ?? null,
            $data['title'],
            $data['description'] ?? '',
            $data['status'] ?? 'todo',
            $data['assignee_id'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE tasks
            SET project_id = ?, sprint_id = ?, story_id = ?, title = ?, description = ?, status = ?, assignee_id = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['project_id'],
            $data['sprint_id'] ?? null,
            $data['story_id'] ?? null,
            $data['title'],
            $data['description'] ?? '',
            $data['status'] ?? 'todo',
            $data['assignee_id'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
