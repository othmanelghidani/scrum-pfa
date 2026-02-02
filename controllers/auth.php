<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = current_user();

render_header('Profil');
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Profil</h2>
    </div>
    <p><strong>Nom :</strong> <?php echo safe($user['full_name']); ?></p>
    <p><strong>Email :</strong> <?php echo safe($user['email']); ?></p>
    <p><strong>Rôle :</strong> <?php echo safe($user['role']); ?></p>
    <p><a class="btn btn-danger" href="index.php?page=login&logout=1">Déconnexion</a></p>
</div>
<?php
render_footer();
