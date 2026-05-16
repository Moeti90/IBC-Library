<?php
// Copy this file and edit your DB credentials
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'ibc_library');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'change-me-in-production');
define('SESSION_LIFETIME', 60 * 60 * 24 * 7); // 7 days
