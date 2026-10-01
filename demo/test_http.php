<?php
$headers = get_headers('http://localhost/DoxaOS/public/login');
echo "RESPONSE HEADER: " . ($headers[0] ?? 'NONE') . "\n";

$body = file_get_contents('http://localhost/DoxaOS/public/login');
echo "BODY LENGTH: " . strlen($body) . "\n";
echo "CONTAINS LOGIN TEXT: " . (strpos($body, 'Sign In to Business OS') !== false ? 'YES' : 'NO') . "\n";
