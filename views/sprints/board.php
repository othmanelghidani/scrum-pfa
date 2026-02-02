<?php
require_once __DIR__ . '/../../includes/functions.php';
$title = 'Sprint board';
render_header($title);
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Sprint board</h2>
    </div>
    <p>Le board est géré par la vue générée dans le contrôleur.</p>
</div>
<?php render_footer(); ?>
