<?php
require_once __DIR__ . '/models/Database.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    $pdo = Database::getConnection();
    $stmt = $pdo->query('SELECT NOW() as now');
    $now = $stmt->fetchColumn();
    echo "Connexion OK\n";
    echo "Serveur MySQL répond: {$now}\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo "Erreur de connexion: " . $e->getMessage();
}
