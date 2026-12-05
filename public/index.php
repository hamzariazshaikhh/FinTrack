<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

use FinTrack\Config\DatabaseConfig;
use FinTrack\Controllers\AuthController;
use FinTrack\Controllers\DashboardController;
use FinTrack\Controllers\ProfileController;
use FinTrack\Core\Database;
use FinTrack\Core\Router;
use FinTrack\Core\Session;
use FinTrack\Repositories\UserRepository;
use FinTrack\Services\AuthService;


use FinTrack\Controllers\AccountController;
use FinTrack\Controllers\CategoryController;
use FinTrack\Controllers\TransactionController;
use FinTrack\Repositories\AccountRepository;
use FinTrack\Repositories\CategoryRepository;
use FinTrack\Repositories\TransactionRepository;
use FinTrack\Services\AccountService;
use FinTrack\Services\CategoryService;
use FinTrack\Services\TransactionService;


use FinTrack\Controllers\TransferController;
use FinTrack\Repositories\TransferRepository;
use FinTrack\Services\TransferService;

use FinTrack\Controllers\ReportController;


Session::start();

$router = new Router();

$database = Database::getInstance(
    DatabaseConfig::DSN,
    DatabaseConfig::USERNAME,
    DatabaseConfig::PASSWORD
);

$authService = new AuthService(
    new UserRepository($database->getPdo())
);

$accountRepository = new AccountRepository($database->getPdo());
$categoryRepository = new CategoryRepository($database->getPdo());
$transactionRepository = new TransactionRepository($database->getPdo());

$accountService = new AccountService($accountRepository);
$categoryService = new CategoryService($categoryRepository);
$transactionService = new TransactionService(
    $transactionRepository,
    $accountRepository,
    $categoryRepository,
    $database->getPdo()
);

$accountController = new AccountController($authService, $accountService);
$categoryController = new CategoryController($authService, $categoryService);
$transactionController = new TransactionController(
    $authService,
    $transactionService,
    $accountService,
    $categoryService
);


$authController = new AuthController($authService);
$dashboardController = new DashboardController(
    $authService,
    $accountService,
    $transactionService,
    $categoryService
);
$profileController = new ProfileController($authService);

$transferRepository = new TransferRepository($database->getPdo());
$transferService = new TransferService(
    $transferRepository,
    $accountRepository,
    $database->getPdo()
);
$transferController = new TransferController(
    $authService,
    $transferService,
    $accountService
);

$reportController = new ReportController(
    $authService,
    $transactionService,
    $accountService
);


require dirname(__DIR__) . '/routes/web.php';

// --- Base path handling (Phase 3 fix; harmless if document root is public/) ---
$uri = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

if ($basePath !== '' && str_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath));
}

if (str_ends_with($uri, '/index.php')) {
    $uri = substr($uri, 0, -strlen('/index.php'));
}

$uri = rtrim($uri, '/') ?: '/';

try {
    $response = $router->dispatch(
        (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'),
        $uri
    );
} catch (Throwable $e) {
    http_response_code(500);
    $response = '<h1>Application error</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>';
}

echo $response;
