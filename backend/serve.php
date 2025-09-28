<?php

$host = '127.0.0.1';
$port = 8000;
$documentRoot = __DIR__ . '/public';

echo "Starting Billing Application server at http://{$host}:{$port}\n";
echo "Document root: {$documentRoot}\n";
echo "Press Ctrl+C to stop the server\n\n";

$command = "php -S {$host}:{$port} -t {$documentRoot}";
passthru($command);
?>