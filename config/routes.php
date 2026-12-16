<?php

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    $routes->setRouteClass(DashedRoute::class);

    // Admin Prefix
    $routes->prefix('Admin', function (RouteBuilder $builder): void {

        $builder->connect('/dashboard', [
            'controller' => 'Dashboard',
            'action' => 'index',
        ]);

        $builder->fallbacks();
    });

    // Public Routes
    $routes->scope('/', function (RouteBuilder $builder): void {

        $builder->connect('/', [
            'controller' => 'Pages',
            'action' => 'display',
            'home',
        ]);

        $builder->connect('/users/login', [
            'controller' => 'Users',
            'action' => 'login',
        ]);

        $builder->connect('/users/logout', [
            'controller' => 'Users',
            'action' => 'logout',
        ])->setMethods(['POST']);

        $builder->connect('/pages/*', 'Pages::display');

        $builder->fallbacks();
    });
};
