<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Story.php';
require_once __DIR__ . '/../models/Project.php';
require_login();

$can_edit = has_role(['admin', 'product_owner']);
$projects = Project::all();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $can_edit) {
    $data = [
        'project_id'  => (int)($_POST['project_id'] ?? 0),
        'title'       => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'status'      => $_POST['status'] ?? 'ready',
        'points'      => (int)($_POST['points'] ?? 0),
    ];
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        Story::update($id, $data);
        flash('success', 'User story mise à jour');
    } else {
        Story::create($data);
        flash('success', 'User story créée');
    }
    redirect('index.php?page=backlog');
}

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete' && $can_edit) {
    Story::delete((int)$_GET['id']);
    flash('success', 'User story supprimée');
    redirect('index.php?page=backlog');
}

$editStory = null;
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'edit') {
    $editStory = Story::find((int)$_GET['id']);
}

$stories = Story::all();

render_header('Backlog');
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $editStory ? 'Éditer' : 'Créer'; ?> une user story</h2>
    </div>
    <?php if ($can_edit): ?>
        <form method="POST" action="index.php?page=backlog">
            <input type="hidden" name="id" value="<?php echo $editStory['id'] ?? ''; ?>">
            <div class="form-group">
                <label class="form-label">Projet</label>
                <select class="form-control" name="project_id" required>
                    <?php foreach ($projects as $project): ?>
                        <option value="<?php echo $project['id']; ?>" <?php echo isset($editStory['project_id']) && $editStory['project_id'] == $project['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($project['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Titre</label>
                <input class="form-control" type="text" name="title" required value="<?php echo safe($editStory['title'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description"><?php echo safe($editStory['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" name="status">
                    <?php foreach (['ready','in_progress','done','blocked'] as $status): ?>
                        <option value="<?php echo $status; ?>" <?php echo (($editStory['status'] ?? '') === $status) ? 'selected' : ''; ?>>
                            <?php echo ucfirst(str_replace('_',' ', $status)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Points</label>
                <input class="form-control" type="number" name="points" min="0" value="<?php echo safe((string)($editStory['points'] ?? '0')); ?>">
            </div>
            <button class="btn btn-primary" type="submit"><?php echo $editStory ? 'Mettre à jour' : 'Créer'; ?></button>
        </form>
    <?php else: ?>
        <p>Lecture seule (vous n'avez pas les droits pour créer/éditer).</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Backlog</h2>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Projet</th>
                <th>Status</th>
                <th>Points</th>
                <?php if ($can_edit): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stories as $story): ?>
                <tr>
                    <td><?php echo $story['id']; ?></td>
                    <td><?php echo safe($story['title']); ?></td>
                    <td><?php echo safe($story['project_name'] ?? ''); ?></td>
                    <td><span class="badge badge-secondary"><?php echo safe($story['status']); ?></span></td>
                    <td><?php echo safe((string)$story['points']); ?></td>
                    <?php if ($can_edit): ?>
                        <td>
                            <a class="btn btn-sm btn-success" href="index.php?page=backlog&action=edit&id=<?php echo $story['id']; ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?page=backlog&action=delete&id=<?php echo $story['id']; ?>">Suppr</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
render_footer();
