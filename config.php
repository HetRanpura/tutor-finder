<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default WAMP password is empty
define('DB_NAME', 'tutor_finder');

// Application Configuration
define('APP_NAME', 'TutorFinder');
define('APP_URL', 'http://localhost/tutor-finder');
define('SESSION_TIMEOUT', 3600); // 1 hour

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Kolkata');