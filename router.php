<?php
declare(strict_types=1);

$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
if (str_starts_with($path, '/storage') || str_contains($path, '..')) {
    http_response_code(404);
    exit('Not found');
}

$route = trim($path, '/');
$routes = ['' => 'home', 'home' => 'home', 'menu' => 'menu', 'about' => 'about', 'outlet' => 'outlet'];
if (isset($routes[$route])) {
    $_GET['page'] = $routes[$route];
    require __DIR__ . '/index.php';
    return;
}

if ($route !== '' && is_file(__DIR__ . '/' . $route)) {
    return false;
}

http_response_code(404);
echo 'Not found';
