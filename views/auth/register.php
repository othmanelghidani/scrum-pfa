<?php
require_once __DIR__ . '/../../includes/functions.php';
$title = 'Inscription';
render_header($title);
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Inscription (exemple)</h2>
    </div>
    <p>Le flux d’inscription n’est pas activé dans cette démo. Utilisez les comptes de test.</p>
    <ul>
        <li>admin@scrum.com / password</li>
        <li>po@scrum.com / password</li>
        <li>dev1@scrum.com / password</li>
    </ul>
</div>
<?php render_footer(); ?>
