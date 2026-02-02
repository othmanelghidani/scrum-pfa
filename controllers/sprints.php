<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Sprint.php';
require_once __DIR__ . '/../models/Project.php';
require_login();

$can_edit = has_role(['admin', 'product_owner']);
$projects = Project::all();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $can_edit) {
    $data = [
        'project_id' => (int)($_POST['project_id'] ?? 0),
        'name'       => trim($_POST['name'] ?? ''),
        'start_date' => $_POST['start_date'] ?? null,
        'end_date'   => $_POST['end_date'] ?? null,
        'status'     => $_POST['status'] ?? 'planned',
    ];
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        Sprint::update($id, $data);
        flash('success', 'Sprint mis à jour');
    } else {
        Sprint::create($data);
        flash('success', 'Sprint créé');
    }
    redirect('index.php?page=sprints');
}

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete' && $can_edit) {
    Sprint::delete((int)$_GET['id']);
    flash('success', 'Sprint supprimé');
    redirect('index.php?page=sprints');
}

$editSprint = null;
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'edit') {
    $editSprint = Sprint::find((int)$_GET['id']);
}

$sprints = Sprint::all();

render_header('Sprints');
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $editSprint ? 'Éditer' : 'Planifier'; ?> un sprint</h2>
    </div>
    <?php if ($can_edit): ?>
        <form method="POST" action="index.php?page=sprints">
            <input type="hidden" name="id" value="<?php echo $editSprint['id'] ?? ''; ?>">
            <div class="form-group">
                <label class="form-label">Projet</label>
                <select class="form-control" name="project_id" required>
                    <?php foreach ($projects as $project): ?>
                        <option value="<?php echo $project['id']; ?>" <?php echo isset($editSprint['project_id']) && $editSprint['project_id'] == $project['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($project['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Nom</label>
                <input class="form-control" type="text" name="name" required value="<?php echo safe($editSprint['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Début</label>
                <input class="form-control" type="date" name="start_date" value="<?php echo safe($editSprint['start_date'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Fin</label>
                <input class="form-control" type="date" name="end_date" value="<?php echo safe($editSprint['end_date'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" name="status">
                    <?php foreach (['planned','in_progress','done','closed'] as $status): ?>
                        <option value="<?php echo $status; ?>" <?php echo (($editSprint['status'] ?? '') === $status) ? 'selected' : ''; ?>>
                            <?php echo ucfirst(str_replace('_',' ', $status)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary" type="submit"><?php echo $editSprint ? 'Mettre à jour' : 'Créer'; ?></button>
        </form>
    <?php else: ?>
        <p>Lecture seule (vous n'avez pas les droits pour créer/éditer).</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Sprints</h2>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Projet</th>
                <th>Status</th>
                <th>Début</th>
                <th>Fin</th>
                <?php if ($can_edit): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sprints as $sprint): ?>
                <tr>
                    <td><?php echo $sprint['id']; ?></td>
                    <td><?php echo safe($sprint['name']); ?></td>
                    <td><?php echo safe($sprint['project_name'] ?? ''); ?></td>
                    <td><span class="badge badge-secondary"><?php echo safe($sprint['status']); ?></span></td>
                    <td><?php echo safe($sprint['start_date']); ?></td>
                    <td><?php echo safe($sprint['end_date']); ?></td>
                    <?php if ($can_edit): ?>
                        <td>
                            <a class="btn btn-sm btn-success" href="index.php?page=sprints&action=edit&id=<?php echo $sprint['id']; ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?page=sprints&action=delete&id=<?php echo $sprint['id']; ?>">Suppr</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
render_footer();
