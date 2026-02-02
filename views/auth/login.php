<?php
require_once __DIR__ . '/../../includes/functions.php';
$title = 'Connexion';
render_header($title);
?>
<div class="login-container">
    <div class="login-box">
        <div class="login-header">
            <h1>Scrum PFA</h1>
            <p>Connectez-vous</p>
        </div>
        <form method="POST" action="index.php?page=login">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required placeholder="admin@scrum.com">
            </div>
            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <input class="form-control" type="password" name="password" required placeholder="password">
            </div>
            <button class="btn btn-primary" style="width: 100%;" type="submit">Se connecter</button>
        </form>
    </div>
</div>
<?php render_footer(); ?>
