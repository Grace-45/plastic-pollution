<?php
require_once __DIR__ . '/../includes/config/database.php';
require_once __DIR__ . '/../includes/functions/auth.php';

require_post();
session_destroy();
json_response(['ok' => true, 'message' => 'Logged out']);
