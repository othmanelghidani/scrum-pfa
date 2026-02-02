<?php
require_once __DIR__ . '/../../includes/functions.php';
$title = 'Rétro';
render_header($title);
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Rétrospectives</h2>
    </div>
    <p>Liste gérée via le contrôleur retro.php.</p>
</div>
<?php render_footer(); ?>
