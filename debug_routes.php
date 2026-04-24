<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get all routes
$routes = app('router')->getRoutes();

echo "=== ALL ADMIN ROUTES ===\n";
foreach ($routes as $route) {
    if (strpos($route->uri, 'admin') !== false || strpos($route->uri, 'login') !== false) {
        $methods = implode('|', $route->methods);
        echo sprintf("%-10s %-40s %s\n", $methods, $route->uri, $route->action['controller'] ?? 'N/A');
    }
}

echo "\n=== TOTAL ROUTES ===\n";
echo "Total: " . count($routes) . " routes\n";

echo "\n=== CHECKING /API/ADMIN/LOGIN SPECIFICALLY ===\n";
$found = false;
foreach ($routes as $route) {
    if ($route->uri === 'api/admin/login') {
        $found = true;
        echo "FOUND: " . implode('|', $route->methods) . " " . $route->uri . " => " . $route->action['controller'] . "\n";
        echo "Middleware: " . implode(', ', $route->middleware()) . "\n";
    }
}

if (!$found) {
    echo "NOT FOUND!\n";
}
