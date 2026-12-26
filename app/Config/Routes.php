<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Scoreboard::index');

// CampusMatch Auth routes (using Login controller)
$routes->get('login', 'Login::index');
$routes->get('login/dev', 'Login::dev');
$routes->get('auth/google', 'Login::google');
$routes->get('auth/google/callback', 'Login::callback');

$routes->group('admin', ['filter' => ['csrf', \App\Filters\AdminFilter::class]], static function ($routes) {
    $routes->post('logout', 'Login::logout');
    $routes->get('events', 'Events::index');
    $routes->post('events/save', 'Events::save');
    $routes->post('events/finalize/(:num)', 'Events::finalize/$1');
    $routes->get('committees', 'Committees::index');
    $routes->post('committees/save/(:num)', 'Committees::save/$1');
    $routes->get('results', 'Results::index');
    $routes->post('results/medal/confirm/(:num)', 'Results::confirmMedal/$1');
    $routes->post('results/medal/revert/(:num)', 'Results::revertMedal/$1');
    $routes->post('results/winner/confirm/(:num)', 'Results::confirmWinner/$1');
    $routes->post('results/winner/revert/(:num)', 'Results::revertWinner/$1');
    foreach (['sports' => 'Sports', 'teams' => 'Teams', 'matches' => 'Matches'] as $path => $controller) {
        $routes->get($path, "$controller::index");
        $routes->get("$path/edit/(:num)", "$controller::index/$1");
        $routes->post("$path/save", "$controller::save");
        $routes->post("$path/save/(:num)", "$controller::save/$1");
        $routes->post("$path/delete/(:num)", "$controller::delete/$1");
    }
});

$routes->group('committee', ['filter' => 'csrf'], static function ($routes) {
    $routes->get('login', 'Committee::login');
    $routes->post('login', 'Committee::attempt');
    $routes->group('', ['filter' => \App\Filters\CommitteeFilter::class], static function ($routes) {
        $routes->get('/', 'Committee::index');
        $routes->get('edit/(:num)', 'Committee::index/$1');
        $routes->post('logout', 'Committee::logout');
        $routes->post('medal', 'Committee::medal');
        $routes->post('medal/(:num)', 'Committee::medal/$1');
        $routes->post('medal/delete/(:num)', 'Committee::deleteMedal/$1');
        $routes->post('winner/(:num)', 'Committee::winner/$1');
    });
});
