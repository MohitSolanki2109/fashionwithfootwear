<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

destroyCurrentSession();

if (isset($_GET['silent'])) {
    http_response_code(204);
    exit;
}

header('Location: login.php');
exit;
