<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'ScoreboardController::index');
$routes->get('api/scoreboard', 'ScoreboardController::data');
$routes->get('leaderboard/export', 'ScoreboardController::exportCsv');

// Dual Auth: Coordinator (Google OAuth / Local Dev) + Scorekeeper (Access Code)
$routes->get('login', 'AuthController::loginPage');
$routes->get('auth/google', 'AuthController::googleRedirect');
$routes->get('auth/google/callback', 'AuthController::googleCallback');
$routes->post('auth/scorekeeper', 'AuthController::scorekeeperLogin');
$routes->get('logout', 'AuthController::logout');

// Coordinator Routes
$routes->group('coordinator', ['filter' => 'coordinatorAuth'], function ($routes) {
    $routes->get('dashboard', 'CoordinatorController::dashboard');
    $routes->post('matches/create', 'CoordinatorController::createMatch');
    $routes->post('matches/(:num)/status', 'CoordinatorController::updateStatus/$1');
    $routes->post('matches/(:num)/delete', 'CoordinatorController::deleteMatch/$1');
    $routes->post('matches/generate-round-robin', 'CoordinatorController::generateRoundRobin');
});

// Scorekeeper Routes
$routes->group('scorekeeper', ['filter' => 'scorekeeperAuth'], function ($routes) {
    $routes->get('console', 'ScorekeeperController::console');
    $routes->post('scores/update', 'ScorekeeperController::updateScore');
});
