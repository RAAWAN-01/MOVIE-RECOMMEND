<?php
/**
 * Authentication Middleware
 * Protects routes that require login
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database and functions
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
