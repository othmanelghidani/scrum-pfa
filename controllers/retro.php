<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Retro.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Sprint.php';
require_login();

$can_edit = has_role(['admin', 'product_owner']);
$projects = Project::all();
$sprints  = Sprint::all();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $can_edit) {
    $data = [
        'project_id' => (int)($_POST['project_id'] ?? 0),
        'sprint_id'  => (int)($_POST['sprint_id'] ?? 0) ?: null,
        'type'       => $_POST['type'] ?? 'keep',
        'text'       => trim($_POST['text'] ?? ''),
    ];
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        Retro::update($id, $data);
        flash('success', 'Note rétro mise à jour');
    } else {
        Retro::create($data);
        flash('success', 'Note rétro ajoutée');
    }
    redirect('index.php?page=retro');
}

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete' && $can_edit) {
    Retro::delete((int)$_GET['id']);
    flash('success', 'Note rétro supprimée');
    redirect('index.php?page=retro');
}

$editRetro = null;
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'edit') {
    $editRetro = Retro::find((int)$_GET['id']);
}

$retros = Retro::all();

render_header('Rétrospectives');
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $editRetro ? 'Éditer' : 'Ajouter'; ?> une note rétro</h2>
    </div>
    <?php if ($can_edit): ?>
        <form method="POST" action="index.php?page=retro">
            <input type="hidden" name="id" value="<?php echo $editRetro['id'] ?? ''; ?>">
            <div class="form-group">
                <label class="form-label">Projet</label>
                <select class="form-control" name="project_id" required>
                    <?php foreach ($projects as $project): ?>
                        <option value="<?php echo $project['id']; ?>" <?php echo isset($editRetro['project_id']) && $editRetro['project_id'] == $project['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($project['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sprint</label>
                <select class="form-control" name="sprint_id">
                    <option value="">-- Aucun --</option>
                    <?php foreach ($sprints as $sprint): ?>
                        <option value="<?php echo $sprint['id']; ?>" <?php echo isset($editRetro['sprint_id']) && $editRetro['sprint_id'] == $sprint['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($sprint['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Type</label>
                <select class="form-control" name="type">
                    <?php foreach (['keep','start','stop'] as $type): ?>
                        <option value="<?php echo $type; ?>" <?php echo (($editRetro['type'] ?? '') === $type) ? 'selected' : ''; ?>>
                            <?php echo ucfirst($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Note</label>
                <textarea class="form-control" name="text" required><?php echo safe($editRetro['text'] ?? ''); ?></textarea>
            </div>
            <button class="btn btn-primary" type="submit"><?php echo $editRetro ? 'Mettre à jour' : 'Ajouter'; ?></button>
        </form>
    <?php else: ?>
        <p>Lecture seule (vous n'avez pas les droits pour créer/éditer).</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Rétro</h2>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Projet</th>
                <th>Sprint</th>
                <th>Type</th>
                <th>Note</th>
                <?php if ($can_edit): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($retros as $retro): ?>
                <tr>
                    <td><?php echo $retro['id']; ?></td>
                    <td><?php echo safe($retro['project_name'] ?? ''); ?></td>
                    <td><?php echo safe($retro['sprint_name'] ?? ''); ?></td>
                    <td><span class="badge badge-secondary"><?php echo safe($retro['type']); ?></span></td>
                    <td><?php echo safe($retro['text']); ?></td>
                    <?php if ($can_edit): ?>
                        <td>
                            <a class="btn btn-sm btn-success" href="index.php?page=retro&action=edit&id=<?php echo $retro['id']; ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?page=retro&action=delete&id=<?php echo $retro['id']; ?>">Suppr</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
render_footer();
