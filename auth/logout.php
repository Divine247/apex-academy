<?php
// Use auth helper to compute base-aware URLs
require_once __DIR__ . '/check.php';

session_unset();
session_destroy();
header('Location: ' . app_url('index.php'));
exit;
