<?php
// Shared helpers for DB-backed app

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/User.php';

function safe(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

// --- Auth helpers ----------------------------------------------------------
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function has_role($roles): bool
{
    $user = current_user();
    if (!$user) {
        return false;
    }
    $roles = (array) $roles;
    return in_array($user['role'], $roles, true);
}

function require_login($roles = null): void
{
    if (!current_user()) {
        redirect('index.php?page=login');
    }
    if ($roles !== null && !has_role($roles)) {
        http_response_code(403);
        echo "<p>Accès refusé</p>";
        exit;
    }
}

function login_user(string $email, string $password): bool
{
    $user = User::findByEmail($email);
    if (!$user) {
        return false;
    }
    if (!password_verify($password, $user['password'])) {
        return false;
    }

    User::touchLogin((int)$user['id']);

    $_SESSION['user'] = [
        'id'        => $user['id'],
        'full_name' => $user['full_name'],
        'email'     => $user['email'],
        'role'      => $user['role'],
    ];

    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    session_destroy();
}

// --- UI helpers ------------------------------------------------------------
function render_header(string $title): void
{
    $user = current_user();
    $flash = get_flash();
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo safe($title); ?> - Scrum PFA</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            neon: {
                                100: '#e0f7ff',
                                300: '#6be7ff',
                                500: '#24d3ee',
                                700: '#0ea5e9',
                            },
                            midnight: '#0b1224',
                            panel: '#0f172a',
                        },
                        boxShadow: {
                            glow: '0 10px 50px rgba(36, 211, 238, 0.35)',
                        },
                    }
                }
            };
        </script>
        <link rel="stylesheet" href="style.css">
        <script src="script.js" defer></script>
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="fixed inset-x-0 top-0 z-20 bg-slate-900/70 backdrop-blur border-b border-cyan-400/20 shadow-[0_10px_40px_rgba(0,0,0,0.4)]">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a class="flex items-center gap-2 text-lg font-semibold text-white tracking-tight" href="index.php?page=dashboard">
                <span class="h-8 w-8 rounded-full bg-gradient-to-br from-cyan-400 to-sky-600 shadow-glow"></span>
                <span>Scrum<span class="text-cyan-300">PFA</span></span>
            </a>
            <nav class="hidden md:flex items-center gap-3 text-sm font-medium" id="navDesktop">
                <a class="nav-link" href="index.php?page=dashboard">Dashboard</a>
                <a class="nav-link" href="index.php?page=projects">Projects</a>
                <a class="nav-link" href="index.php?page=backlog">Backlog</a>
                <a class="nav-link" href="index.php?page=sprints">Sprints</a>
                <a class="nav-link" href="index.php?page=tasks">Tasks</a>
                <a class="nav-link" href="index.php?page=retro">Retro</a>
                <a class="nav-link" href="index.php?page=users">Users</a>
            </nav>
            <div class="flex items-center gap-3 text-xs md:text-sm">
                <?php if ($user): ?>
                    <span class="px-3 py-1 rounded-full bg-white/5 border border-cyan-400/30 text-cyan-100">
                        <?php echo safe($user['full_name']); ?> · <?php echo safe($user['role']); ?>
                    </span>
                    <a class="btn btn-ghost hidden md:inline-flex" href="index.php?page=login&logout=1">Déconnexion</a>
                <?php else: ?>
                    <a class="btn btn-primary hidden md:inline-flex" href="index.php?page=login">Connexion</a>
                <?php endif; ?>
                <button id="mobileMenuBtn" class="md:hidden inline-flex items-center justify-center h-10 w-10 rounded-full border border-cyan-400/40 text-cyan-200 hover:border-cyan-300 transition">
                    <span class="sr-only">Menu</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7h16M4 12h16M4 17h10" />
                    </svg>
                </button>
            </div>
        </div>
        <div id="mobileNav" class="md:hidden hidden px-4 pb-4 space-y-2 text-sm bg-slate-900/90 border-t border-cyan-400/20">
            <a class="nav-link block" href="index.php?page=dashboard">Dashboard</a>
            <a class="nav-link block" href="index.php?page=projects">Projects</a>
            <a class="nav-link block" href="index.php?page=backlog">Backlog</a>
            <a class="nav-link block" href="index.php?page=sprints">Sprints</a>
            <a class="nav-link block" href="index.php?page=tasks">Tasks</a>
            <a class="nav-link block" href="index.php?page=retro">Retro</a>
            <a class="nav-link block" href="index.php?page=users">Users</a>
            <?php if ($user): ?>
                <a class="btn btn-ghost w-full justify-center" href="index.php?page=login&logout=1">Déconnexion</a>
            <?php else: ?>
                <a class="btn btn-primary w-full justify-center" href="index.php?page=login">Connexion</a>
            <?php endif; ?>
        </div>
    </div>
    <main class="max-w-6xl mx-auto px-4 pt-24 pb-12 space-y-6">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo safe($flash['type']); ?>">
                <?php echo safe($flash['message']); ?>
            </div>
        <?php endif; ?>
    <?php
}

function render_footer(): void
{
    ?>
    </main>
    </body>
    </html>
    <?php
}

// --- Data helpers ----------------------------------------------------------
function count_by_status(array $items, string $field): array
{
    $counts = [];
    foreach ($items as $item) {
        $status = $item[$field] ?? 'unknown';
        $counts[$status] = ($counts[$status] ?? 0) + 1;
    }
    return $counts;
}
