<?php

header('Content-Type: text/html; charset=utf-8');

$appName = getenv('APP_NAME') ?: 'FrajomidaSmoke';
$dbHost = getenv('DB_HOST') ?: 'not-set';

?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></title>
  <style>
    body { font-family: -apple-system, Segoe UI, sans-serif; margin: 2rem; }
    .card { max-width: 760px; border: 1px solid #ddd; padding: 1rem 1.25rem; border-radius: 10px; }
    code { background: #f5f5f5; padding: 0.1rem 0.3rem; border-radius: 4px; }
  </style>
</head>
<body>
  <div class="card">
    <h1><?php echo htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></h1>
    <p>Laravel/PHP smoke deployment is running.</p>
    <p>DB host from env: <code><?php echo htmlspecialchars($dbHost, ENT_QUOTES, 'UTF-8'); ?></code></p>
    <p>If you see this page from the tenant URL, web root and routing are correct.</p>
  </div>
</body>
</html>
