<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Sprint.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Story.php';
require_login();

$projects = Project::all();
$sprints  = Sprint::all();
$tasks    = Task::all();
$stories  = Story::all();

$taskStatus = count_by_status($tasks, 'status');
$sprintStatus = count_by_status($sprints, 'status');

// Aggregations for charts
$tasksPerProject = [];
foreach ($tasks as $task) {
    $key = $task['project_name'] ?? ('Projet #' . $task['project_id']);
    $tasksPerProject[$key] = ($tasksPerProject[$key] ?? 0) + 1;
}

$sprintsPerProject = [];
foreach ($sprints as $sprint) {
    $key = $sprint['project_name'] ?? ('Projet #' . $sprint['project_id']);
    $sprintsPerProject[$key] = ($sprintsPerProject[$key] ?? 0) + 1;
}

$timeline = [];
foreach ($sprints as $sprint) {
    if (!empty($sprint['start_date'])) {
        $timeline[$sprint['start_date']] = ($timeline[$sprint['start_date']] ?? 0) + 1;
    }
}

render_header('Dashboard');
?>
<section class="grid md:grid-cols-2 gap-4">
    <div class="card">
        <div class="card-header">
            <div>
                <p class="text-xs uppercase tracking-wide text-cyan-200">Vue d'ensemble</p>
                <h2 class="card-title">KPI Scrum</h2>
            </div>
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo count($projects); ?></div>
                <div class="stat-label">Projets</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count($sprints); ?></div>
                <div class="stat-label">Sprints</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count($tasks); ?></div>
                <div class="stat-label">Tâches</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count($stories); ?></div>
                <div class="stat-label">Stories</div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Tâches par statut</h2>
            <span class="badge badge-info">Live</span>
        </div>
        <canvas id="chartStatus" height="180"></canvas>
    </div>
</section>

<section class="grid md:grid-cols-2 gap-4">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Tâches par projet</h2>
        </div>
        <canvas id="chartProjects" height="180"></canvas>
    </div>
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Sprints programmés</h2>
        </div>
        <canvas id="chartTimeline" height="180"></canvas>
    </div>
</section>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Kanban express</h2>
    </div>
    <div class="kanban-board">
        <?php foreach (['todo','in_progress','planned','done'] as $status): ?>
            <div class="kanban-column">
                <div class="column-header">
                    <span class="column-title"><?php echo strtoupper(str_replace('_',' ', $status)); ?></span>
                    <span class="task-count"><?php echo $taskStatus[$status] ?? 0; ?></span>
                </div>
                <?php foreach ($tasks as $task): ?>
                    <?php if ($task['status'] === $status): ?>
                        <div class="task-card">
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
        <h2 class="card-title">Sprints</h2>
        <div>
            <?php foreach ($sprintStatus as $label => $count): ?>
                <span class="badge badge-info"><?php echo safe($label); ?>: <?php echo $count; ?></span>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Projet</th>
                    <th>Status</th>
                    <th>Période</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sprints as $sprint): ?>
                    <tr>
                        <td><?php echo $sprint['id']; ?></td>
                        <td><?php echo safe($sprint['name']); ?></td>
                        <td><?php echo safe($sprint['project_name'] ?? ''); ?></td>
                        <td><span class="badge badge-secondary"><?php echo safe($sprint['status']); ?></span></td>
                        <td><?php echo safe($sprint['start_date']); ?> → <?php echo safe($sprint['end_date']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.dashboardData = {
        statusLabels: <?php echo json_encode(array_keys($taskStatus)); ?>,
        statusValues: <?php echo json_encode(array_values($taskStatus)); ?>,
        projectLabels: <?php echo json_encode(array_keys($tasksPerProject)); ?>,
        projectValues: <?php echo json_encode(array_values($tasksPerProject)); ?>,
        timelineLabels: <?php echo json_encode(array_keys($timeline)); ?>,
        timelineValues: <?php echo json_encode(array_values($timeline)); ?>
    };
</script>
<?php
render_footer();
