<?php

/**
 * Handle a single file upload.
 * Returns the relative path on success, or null on failure.
 */
function handle_upload(string $inputName, string $destDir = 'assets/uploads/attachments', array $allowedTypes = ['image/jpeg','image/png','image/gif','image/webp']): ?string
{
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $file = $_FILES[$inputName];
    if (!in_array($file['type'], $allowedTypes, true)) {
        return null;
    }

    if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('upload_', true) . ($ext ? '.' . $ext : '');
    $target = rtrim($destDir, '/\\') . DIRECTORY_SEPARATOR . $name;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }

    return $target;
}
