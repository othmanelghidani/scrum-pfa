<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Sprint.php';
require_once __DIR__ . '/../models/Story.php';
require_once __DIR__ . '/../models/User.php';
require_login();

$can_edit = has_role(['admin', 'product_owner', 'developer']);
$projects = Project::all();
$sprints  = Sprint::all();
$stories  = Story::all();
$users    = User::all();

// AJAX move (drag & drop)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'move') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (!$can_edit || !$id || !in_array($status, ['todo','planned','in_progress','done','blocked'], true)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => 'Action refusée']);
        exit;
    }
    $task = Task::find($id);
    if (!$task) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => 'Tâche introuvable']);
        exit;
    }
    Task::update($id, array_merge($task, ['status' => $status]));
    header('Content-Type: application/json');
    echo json_encode(['ok' => true]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $can_edit) {
    $data = [
        'project_id'  => (int)($_POST['project_id'] ?? 0),
        'sprint_id'   => (int)($_POST['sprint_id'] ?? 0) ?: null,
        'story_id'    => (int)($_POST['story_id'] ?? 0) ?: null,
        'title'       => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'status'      => $_POST['status'] ?? 'todo',
        'assignee_id' => (int)($_POST['assignee_id'] ?? 0) ?: null,
    ];
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        Task::update($id, $data);
        flash('success', 'Tâche mise à jour');
    } else {
        Task::create($data);
        flash('success', 'Tâche créée');
    }
    redirect('index.php?page=tasks');
}

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete' && $can_edit) {
    Task::delete((int)$_GET['id']);
    flash('success', 'Tâche supprimée');
    redirect('index.php?page=tasks');
}

$editTask = null;
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'edit') {
    $editTask = Task::find((int)$_GET['id']);
}

$tasks = Task::all();
$statusLabels = [
    'todo' => 'À faire',
    'planned' => 'Planifié',
    'in_progress' => 'En cours',
    'done' => 'Fait',
    'blocked' => 'Bloqué'
];

render_header('Tasks');
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Kanban interactif</h2>
        <span class="badge badge-info">Drag & Drop</span>
    </div>
    <div class="kanban-board" id="kanbanBoard" data-endpoint="index.php?page=tasks">
        <?php foreach ($statusLabels as $code => $label): ?>
            <div class="kanban-column" data-status="<?php echo $code; ?>">
                <div class="column-header">
                    <span class="column-title"><?php echo safe($label); ?></span>
                    <span class="task-count">
                        <?php echo count(array_filter($tasks, fn($t) => $t['status'] === $code)); ?>
                    </span>
                </div>
                <?php foreach ($tasks as $task): ?>
                    <?php if ($task['status'] === $code): ?>
                        <div class="task-card" draggable="true" data-task-id="<?php echo $task['id']; ?>">
                            <div class="task-title"><?php echo safe($task['title']); ?></div>
                            <div class="task-meta">
                                <span><?php echo safe($task['project_name'] ?? ''); ?></span>
                                <span><?php echo safe($task['sprint_name'] ?? ''); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $editTask ? 'Éditer' : 'Créer'; ?> une tâche</h2>
    </div>
    <?php if ($can_edit): ?>
        <form method="POST" action="index.php?page=tasks">
            <input type="hidden" name="id" value="<?php echo $editTask['id'] ?? ''; ?>">
            <div class="form-group">
                <label class="form-label">Projet</label>
                <select class="form-control" name="project_id" required>
                    <?php foreach ($projects as $project): ?>
                        <option value="<?php echo $project['id']; ?>" <?php echo isset($editTask['project_id']) && $editTask['project_id'] == $project['id'] ? 'selected' : ''; ?>>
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
                        <option value="<?php echo $sprint['id']; ?>" <?php echo isset($editTask['sprint_id']) && $editTask['sprint_id'] == $sprint['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($sprint['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">User story</label>
                <select class="form-control" name="story_id">
                    <option value="">-- Aucune --</option>
                    <?php foreach ($stories as $story): ?>
                        <option value="<?php echo $story['id']; ?>" <?php echo isset($editTask['story_id']) && $editTask['story_id'] == $story['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($story['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Titre</label>
                <input class="form-control" type="text" name="title" required value="<?php echo safe($editTask['title'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description"><?php echo safe($editTask['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" name="status">
                    <?php foreach (['todo','in_progress','planned','done','blocked'] as $status): ?>
                        <option value="<?php echo $status; ?>" <?php echo (($editTask['status'] ?? '') === $status) ? 'selected' : ''; ?>>
                            <?php echo ucfirst(str_replace('_',' ', $status)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Assigné</label>
                <select class="form-control" name="assignee_id">
                    <option value="">-- Personne --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo $user['id']; ?>" <?php echo isset($editTask['assignee_id']) && $editTask['assignee_id'] == $user['id'] ? 'selected' : ''; ?>>
                            <?php echo safe($user['full_name']); ?> (<?php echo safe($user['role']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary" type="submit"><?php echo $editTask ? 'Mettre à jour' : 'Créer'; ?></button>
        </form>
    <?php else: ?>
        <p>Lecture seule (vous n'avez pas les droits pour créer/éditer).</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Tâches</h2>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Projet</th>
                <th>Sprint</th>
                <th>Assigné</th>
                <th>Status</th>
                <?php if ($can_edit): ?><th>Actions</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?php echo $task['id']; ?></td>
                    <td><?php echo safe($task['title']); ?></td>
                    <td><?php echo safe($task['project_name'] ?? ''); ?></td>
                    <td><?php echo safe($task['sprint_name'] ?? ''); ?></td>
                    <td><?php echo safe($task['assignee_name'] ?? ''); ?></td>
                    <td><span class="badge badge-secondary"><?php echo safe($task['status']); ?></span></td>
                    <?php if ($can_edit): ?>
                        <td>
                            <a class="btn btn-sm btn-success" href="index.php?page=tasks&action=edit&id=<?php echo $task['id']; ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="index.php?page=tasks&action=delete&id=<?php echo $task['id']; ?>">Suppr</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
render_footer();
