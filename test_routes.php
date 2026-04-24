<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test if AuthController loads
try {
    $controller = new App\Http\Controllers\Api\AuthController();
    echo "AuthController: OK\n";
} catch (Exception $e) {
    echo "AuthController Error: " . $e->getMessage() . "\n";
}

// Test route list
$routes = app('router')->getRoutes();
foreach ($routes as $route) {
    if (strpos($route->uri, 'admin') !== false) {
        echo "Route: " . $route->methods[0] . " /" . $route->uri . " => " . $route->action['controller'] . "\n";
    }
}

echo "Done\n";
