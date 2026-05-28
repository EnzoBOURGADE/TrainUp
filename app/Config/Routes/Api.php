<?php
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {

    $routes->group('auth', function ($routes) {
        $routes->post('login', 'Auth::login');
    });

    $routes->group('users', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'User::index');
        $routes->get('(:num)', 'User::show/$1');
    });

    $routes->group('exercice', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'Exercices::index');
        $routes->get('(:num)', 'Exercices::show/$1');
        $routes->get('new', 'Exercices::create');
        $routes->get('edit/(:num)', 'Exercices::edit/$1');
        $routes->post('save', 'Exercices::save');
        $routes->post('delete', 'Exercices::delete');
    });

    $routes->group('category', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'Category::index');
        $routes->get('(:num)', 'Category::show/$1');
        $routes->get('new', 'Category::create');
        $routes->get('edit/(:num)', 'Category::edit/$1');
        $routes->post('save', 'Category::save');
        $routes->post('delete', 'Category::delete');
    });

    $routes->group('category-program', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'CategoryProgram::index');
        $routes->get('(:num)', 'CategoryProgram::show/$1');
        $routes->get('new', 'CategoryProgram::create');
        $routes->get('edit/(:num)', 'CategoryProgram::edit/$1');
        $routes->post('save', 'CategoryProgram::save');
        $routes->post('delete', 'CategoryProgram::delete');
    });


    $routes->group('friends', ['filter' => 'apitoken'], function ($routes) {

        $routes->get('user/(:num)', 'Friends::getFriendsByUser/$1');

        $routes->get('all', 'Friends::index');
        $routes->get('(:num)', 'Friends::show/$1');
        $routes->post('new', 'Friends::create');
        $routes->get('edit/(:num)', 'Friends::edit/$1');
        $routes->post('save', 'Friends::save');
        $routes->post('delete/(:num)/(:num)', 'Friends::delete/$1/$2');
    });

    $routes->group('friends-request', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'FriendsRequest::index');
        $routes->get('(:num)', 'FriendsRequest::show/$1');
        $routes->get('new', 'FriendsRequest::create');
        $routes->get('edit/(:num)', 'FriendsRequest::edit/$1');
        $routes->post('save', 'FriendsRequest::save');
        $routes->post('delete', 'FriendsRequest::delete');
    });

    $routes->group('muscles', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'Muscles::index');
        $routes->get('(:num)', 'Muscles::show/$1');
        $routes->get('new', 'Muscles::create');
        $routes->get('edit/(:num)', 'Muscles::edit/$1');
        $routes->post('save', 'Muscles::save');
        $routes->post('delete', 'Muscles::delete');
    });

    $routes->group('program', ['filter' => 'apitoken'], function ($routes) {
        $routes->post('save', 'Program::save');
        $routes->get('user/(:num)', 'Program::getProgramsByUser/$1');
        $routes->get('all', 'Program::index');
        $routes->get('(:num)', 'Program::show/$1');
        $routes->get('new', 'Program::create');
        $routes->get('edit/(:num)', 'Program::edit/$1');
        $routes->delete('delete/(:num)', 'Program::delete/$1');
    });

    $routes->group('series', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'Series::index');
        $routes->get('(:num)', 'Series::show/$1');
        $routes->get('new', 'Series::create');
        $routes->get('edit/(:num)', 'Series::edit/$1');
        $routes->post('save', 'Series::save');
        $routes->post('delete', 'Series::delete');
    });

    $routes->group('workout', ['filter' => 'apitoken'], function ($routes) {
        $routes->get('all', 'Workout::index');
        $routes->get('(:num)', 'Workout::show/$1');
        $routes->get('new', 'Workout::create');
        $routes->get('edit/(:num)', 'Workout::edit/$1');
        $routes->post('save', 'Workout::save');
        $routes->post('delete', 'Workout::delete');
    });

    $routes->get('debug/tokens', 'Debug::index');
});