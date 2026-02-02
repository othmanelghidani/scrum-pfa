<?php
require_once __DIR__ . '/../includes/functions.php';

$error = '';

// Logout flow
if (isset($_GET['logout'])) {
    logout_user();
    header("Location: index.php?page=login");
    exit;
}

// Already logged in
if (current_user()) {
    header("Location: index.php?page=dashboard");
    exit;
}

// Handle login submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Tous les champs sont obligatoires';
    } elseif (!login_user($email, $password)) {
        $error = 'Identifiants incorrects (essayez password)';
    } else {
        header("Location: index.php?page=dashboard");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Scrum PFA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { neon: '#24d3ee' }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-container">
    <div class="login-box">
        <div class="login-header">
            <h1>Scrum PFA</h1>
            <p>Connectez-vous avec les comptes de démo</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required placeholder="admin@scrum.com">
            </div>

            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <input class="form-control" type="password" name="password" required placeholder="password">
            </div>

            <button class="btn btn-primary" style="width: 100%;" type="submit">Se connecter</button>
        </form>

        <div class="test-accounts" style="margin-top: 1.5rem; color: #e2e8f0;">
            <p><strong>Comptes de test :</strong></p>
            <ul style="margin-left: 1rem;">
                <li>admin@scrum.com / password</li>
                <li>po@scrum.com / password</li>
                <li>dev1@scrum.com / password</li>
            </ul>
        </div>
    </div>
</body>
</html>
