<?php

declare(strict_types=1);

/** @var \FinTrack\Core\Router $router */
/** @var \FinTrack\Controllers\AuthController $authController */
/** @var \FinTrack\Controllers\DashboardController $dashboardController */
/** @var \FinTrack\Controllers\ProfileController $profileController */

$router->add('GET',  '/',                [$dashboardController, 'index']);
$router->add('GET',  '/register',        [$authController, 'showRegister']);
$router->add('POST', '/register',        [$authController, 'register']);
$router->add('GET',  '/login',           [$authController, 'showLogin']);
$router->add('POST', '/login',           [$authController, 'login']);
$router->add('POST', '/logout',          [$authController, 'logout']);
$router->add('GET',  '/dashboard',       [$dashboardController, 'index']);
$router->add('GET',  '/profile',         [$profileController, 'show']);
$router->add('POST', '/profile/update',  [$profileController, 'update']);
$router->add('POST', '/profile/password', [$profileController, 'updatePassword']);


/** @var \FinTrack\Controllers\AccountController $accountController */
/** @var \FinTrack\Controllers\CategoryController $categoryController */
/** @var \FinTrack\Controllers\TransactionController $transactionController */

$router->add('GET',  '/accounts',                [$accountController, 'index']);
$router->add('POST', '/accounts',                [$accountController, 'store']);
$router->add('GET',  '/categories',              [$categoryController, 'index']);
$router->add('POST', '/categories',              [$categoryController, 'store']);
$router->add('GET',  '/transactions',            [$transactionController, 'index']);
$router->add('POST', '/transactions',            [$transactionController, 'store']);
$router->add('POST', '/transactions/{id}/void',  [$transactionController, 'void']);


/** @var \FinTrack\Controllers\TransferController $transferController */

$router->add('GET',  '/transfers',               [$transferController, 'index']);
$router->add('POST', '/transfers',               [$transferController, 'store']);
$router->add('POST', '/transfers/{id}/void',     [$transferController, 'void']);


/** @var \FinTrack\Controllers\ReportController $reportController */

$router->add('GET', '/reports', [$reportController, 'index']);
