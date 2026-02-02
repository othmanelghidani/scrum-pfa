<?php
require_once __DIR__ . '/functions.php';

function can_manage_projects(): bool
{
    return has_role(['admin', 'product_owner']);
}

function can_manage_users(): bool
{
    return has_role(['admin']);
}

function can_manage_tasks(): bool
{
    return has_role(['admin', 'product_owner', 'developer']);
}

function ensure_permission(callable $fn): void
{
    if (!$fn()) {
        http_response_code(403);
        echo "<p>Accès refusé</p>";
        exit;
    }
}
