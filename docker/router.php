<?php

declare(strict_types=1);

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uriPath = is_string($uriPath) ? rawurldecode($uriPath) : '/';
$normalized = '/' . ltrim((string) preg_replace('#/+#', '/', $uriPath), '/');
$lower = strtolower($normalized);

// Bloquer l'accès HTTP direct aux fichiers internes et fichiers cachés
if (
    $lower === '/data.json'
    || $lower === '/includes'
    || str_starts_with($lower, '/includes/')
    || $lower === '/components'
    || str_starts_with($lower, '/components/')
    || preg_match('#/\.#', $normalized) === 1
    || str_contains($normalized, '..')
) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo '403 Forbidden';
    return true;
}

return false;
