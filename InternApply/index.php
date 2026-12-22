<?php

require __DIR__ . '/db_connection.php';
require __DIR__ . '/functions.php';

$page = defined('APP_PAGE') ? APP_PAGE : 'home';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$knownStatuses = ['Accepted', 'Rejected'];

// Handle submitted forms before displaying a page.
require __DIR__ . '/actions.php';

// Load the data and display the selected page.
$admin = admin_user($pdo);
require __DIR__ . '/pages.php';
