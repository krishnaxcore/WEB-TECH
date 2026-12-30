<?php require_once __DIR__.'/includes/functions.php'; header('Content-Type: text/plain'); echo 'PHP OK\n'; echo 'Database OK: '.$pdo->query('SELECT 1')->fetchColumn().'\n';
