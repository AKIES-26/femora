<?php
/**
 * FEMORA - Logout Handler (pages/logout.php)
 */
require_once __DIR__ . '/../config/auth.php';

logout_user();

// Start a fresh session briefly just to carry the goodbye flash message
session_start();
set_flash('info', 'You have logged out of FEMORA.');
header('Location: ' . base_url('index.php'));
exit;
