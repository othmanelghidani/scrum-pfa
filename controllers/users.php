<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/User.php';
require_login(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email'     => trim($_POST['email'] ?? ''),
        'role'      => $_POST['role'] ?? 'developer',
        'password'  => $_POST['password'] ?? '',
    ];
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        User::update($id, $data);
        flash('success', 'Utilisateur mis à jour');
    } else {
        User::create($data);
        flash('success', 'Utilisateur créé');
    }
    redirect('index.php?page=users');
}

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'delete') {
    User::delete((int)$_GET['id']);
    flash('success', 'Utilisateur supprimé');
    redirect('index.php?page=users');
}

$editUser = null;
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'edit') {
    $editUser = User::find((int)$_GET['id']);
}

$users = User::all();

render_header('Users');
?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?php echo $editUser ? 'Éditer' : 'Créer'; ?> un utilisateur</h2>
    </div>
    <form method="POST" action="index.php?page=users">
        <input type="hidden" name="id" value="<?php echo $editUser['id'] ?? ''; ?>">
        <div class="form-group">
            <label class="form-label">Nom complet</label>
            <input class="form-control" type="text" name="full_name" required value="<?php echo safe($editUser['full_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required value="<?php echo safe($editUser['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label class="form-label">Rôle</label>
            <select class="form-control" name="role">
                <?php foreach (['admin','product_owner','developer'] as $role): ?>
                    <option value="<?php echo $role; ?>" <?php echo (($editUser['role'] ?? '') === $role) ? 'selected' : ''; ?>>
                        <?php echo ucfirst(str_replace('_',' ', $role)); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label"><?php echo $editUser ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe'; ?></label>
            <input class="form-control" type="password" name="password" <?php echo $editUser ? '' : 'required'; ?>>
        </div>
        <button class="btn btn-primary" type="submit"><?php echo $editUser ? 'Mettre à jour' : 'Créer'; ?></button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Utilisateurs</h2>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Dernière connexion</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo safe($user['full_name']); ?></td>
                    <td><?php echo safe($user['email']); ?></td>
                    <td><span class="badge badge-secondary"><?php echo safe($user['role']); ?></span></td>
                    <td><?php echo safe($user['last_login'] ?? ''); ?></td>
                    <td>
                        <a class="btn btn-sm btn-success" href="index.php?page=users&action=edit&id=<?php echo $user['id']; ?>">Edit</a>
                        <a class="btn btn-sm btn-danger" href="index.php?page=users&action=delete&id=<?php echo $user['id']; ?>">Suppr</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
render_footer();
