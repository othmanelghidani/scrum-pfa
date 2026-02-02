<?php
// Front controller for Scrum PFA

// Always start the session before touching $_SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Core includes (make sure they exist to avoid fatal errors)
$configPath = __DIR__ . '/config.php';
$functionsPath = __DIR__ . '/includes/functions.php';
if (file_exists($configPath)) {
    require_once $configPath;
}
if (file_exists($functionsPath)) {
    require_once $functionsPath;
}

// Determine requested page (default to login)
$page = $_GET['page'] ?? 'login';

// Map routes to controller files
$routes = [
    'login'      => __DIR__ . '/controllers/login.php',
    'dashboard'  => __DIR__ . '/controllers/dashboard.php',
    'projects'   => __DIR__ . '/controllers/projects.php',
    'backlog'    => __DIR__ . '/controllers/backlog.php',
    'sprints'    => __DIR__ . '/controllers/sprints.php',
    'tasks'      => __DIR__ . '/controllers/tasks.php',
    'retro'      => __DIR__ . '/controllers/retro.php',
    'users'      => __DIR__ . '/controllers/users.php',
    'auth'       => __DIR__ . '/controllers/auth.php',
];

// Serve controller if it exists, otherwise show a simple 404
if (isset($routes[$page]) && file_exists($routes[$page])) {
    require $routes[$page];
    exit;
}

http_response_code(404);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page non trouvée</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="centered">
    <div class="card">
        <h1>404</h1>
        <p>La page demandée n'existe pas.</p>
        <p><a href="index.php?page=login">Retour à la connexion</a></p>
    </div>
</body>
</html>
