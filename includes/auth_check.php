<?php
require_once __DIR__ . '/functions.php';

// Simple middleware to protect pages when included
if (!current_user()) {
    redirect('index.php?page=login');
}
