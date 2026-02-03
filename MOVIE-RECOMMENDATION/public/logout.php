<?php
require_once __DIR__ . '/../includes/auth.php';

// Destroy session
session_destroy();

// Redirect to homepage
redirectTo('index.php');
