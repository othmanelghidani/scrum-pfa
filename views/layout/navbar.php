<?php
require_once __DIR__ . '/../../includes/functions.php';
$user = current_user();
?>
<header class="navbar">
    <div class="container">
        <a class="logo" href="index.php?page=dashboard">Scrum<span>PFA</span></a>
        <nav class="nav-links">
            <a href="index.php?page=dashboard">Dashboard</a>
            <a href="index.php?page=projects">Projects</a>
            <a href="index.php?page=backlog">Backlog</a>
            <a href="index.php?page=sprints">Sprints</a>
            <a href="index.php?page=tasks">Tasks</a>
            <a href="index.php?page=retro">Retro</a>
            <a href="index.php?page=users">Users</a>
            <?php if ($user): ?>
                <span class="user-info">Bonjour <?php echo safe($user['full_name']); ?> (<?php echo safe($user['role']); ?>)</span>
                <a href="index.php?page=login&logout=1">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?page=login">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
