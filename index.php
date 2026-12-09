<?php

declare(strict_types=1);

session_start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\BukuController;
use App\Controllers\InfoController;
use App\Core\Router;

$router = new Router();
$bukuController = new BukuController();
$infoController = new InfoController();

$router->get('/', static fn() => $bukuController->index());
$router->get('/buku', static fn() => $bukuController->index());
$router->get('/buku/create', static fn() => $bukuController->create());
$router->post('/buku/store', static fn() => $bukuController->store());
$router->get('/buku/edit', static fn() => $bukuController->edit());
$router->post('/buku/update', static fn() => $bukuController->update());
$router->post('/buku/delete', static fn() => $bukuController->destroy());
$router->get('/tentang', static fn() => $infoController->tentang());

$router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $_SERVER['REQUEST_URI'] ?? '/'
);
