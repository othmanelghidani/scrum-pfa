<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/User.php';
require_login();

$can_edit = has_role(['admin', 'product_owner']);
$users = User::all();

// Handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $can_edit) {
    $data = [
        'name'        => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'owner_id'    => (int)($_POST['owner_id'] ?? 0) ?: null,
        'status'      => $_POST['status'] ?? 'active',
    ];
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        Project::update($id, $data);
        flash('success', 'Projet mis à jour');
    } else {
        Project::create($data);
        flash('success', 'Projet créé');
    }
    redirect('index.php?page=projects');
}

// Handle delete
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete' && $can_edit) {
    Project::delete((int)$_GET['id']);
    flash('success', 'Projet supprimé');
    redirect('index.php?page=projects');
}

$editProject = null;
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'edit') {
    $editProject = Project::find((int)$_GET['id']);
}

$projects = Project::all();

render_header('Projects');
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $editProject ? 'Éditer' : 'Créer'; ?> un projet</h2>
    </div>
    <?php if ($can_edit): ?>
        <form method="POST" action="index.php?page=projects">
            <input type="hidden" name="id" value="<?php echo $editProject['id'] ?? ''; ?>">
            <div class="form-group">
                <label class="form-label">Nom</label>
                <input class="form-control" type="text" name="name" required value="<?php echo safe($editProject['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description"><?php echo safe($editProject['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Owner</label>
                <select class="form-control" name="owner_id">
                    <option value="">-- Aucun --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>" <?php echo isset($editProject['owner_id']) && $editProject['owner_id'] == $user['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($user['full_name']); ?> (<?php echo safe($user['role']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" name="status">
                    <?php foreach (['active','planning','paused','done'] as $status): ?>
                        <option value="<?php echo $status; ?>" <?php echo (($editProject['status'] ?? '') === $status) ? 'selected' : ''; ?>>
                            <?php echo ucfirst($status); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary" type="submit"><?php echo $editProject ? 'Mettre à jour' : 'Créer'; ?></button>
        </form>
    <?php else: ?>
        <p>Lecture seule (vous n'avez pas les droits pour créer/éditer).</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Projets</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <?php if ($can_edit): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $project): ?>
                    <tr>
                        <td><?php echo $project['id']; ?></td>
                        <td><?php echo safe($project['name']); ?></td>
                        <td><?php echo safe($project['owner_name'] ?? ''); ?></td>
                        <td><span class="badge badge-secondary"><?php echo safe($project['status']); ?></span></td>
                        <?php if ($can_edit): ?>
                            <td>
                                <a class="btn btn-sm btn-success" href="index.php?page=projects&action=edit&id=<?php echo $project['id']; ?>">Edit</a>
                                <a class="btn btn-sm btn-danger" href="index.php?page=projects&action=delete&id=<?php echo $project['id']; ?>">Suppr</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
render_footer();
