<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Page d'accueil client : carte du jour (US1 / US2) et fiche plat (US3).
         */
        $builder->connect('/', ['controller' => 'Plats', 'action' => 'index']);
        $builder->connect('/plats/view/{id}', ['controller' => 'Plats', 'action' => 'view'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/plats/photo/{id}', ['controller' => 'Plats', 'action' => 'photo'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);

        /*
         * Panier client en session (US5).
         */
        $builder->connect('/panier', ['controller' => 'Panier', 'action' => 'index']);
        $builder->connect('/panier/ajouter/{id}', ['controller' => 'Panier', 'action' => 'ajouter'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/panier/modifier/{id}', ['controller' => 'Panier', 'action' => 'modifier'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/panier/retirer/{id}', ['controller' => 'Panier', 'action' => 'retirer'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);

        /*
         * Validation et confirmation de commande client (US7, US8).
         */
        $builder->connect('/commandes/passer', ['controller' => 'Commandes', 'action' => 'add']);
        $builder->connect('/commandes/confirmation/{id}', ['controller' => 'Commandes', 'action' => 'confirmation'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);

        /*
         * Espace gérant de M. Payet : connexion, commandes du jour et gestion carte/plats (US9-US14).
         */
        $builder->connect('/gestion', ['controller' => 'Commandes', 'action' => 'index']);
        $builder->connect('/gestion/commandes', ['controller' => 'Commandes', 'action' => 'index']);
        $builder->connect('/gestion/commandes/valider/{id}', ['controller' => 'Commandes', 'action' => 'valider'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/gestion/carte', ['controller' => 'CarteDuJour', 'action' => 'index']);
        $builder->connect('/gestion/carte/basculer/{id}', ['controller' => 'CarteDuJour', 'action' => 'basculer'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/gestion/carte/epuiser/{id}', ['controller' => 'CarteDuJour', 'action' => 'epuiser'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/gestion/plats/ajouter', ['controller' => 'Plats', 'action' => 'add']);
        $builder->connect('/gestion/plats/modifier/{id}', ['controller' => 'Plats', 'action' => 'edit'])
            ->setPass(['id'])
            ->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/gestion/connexion', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/gestion/deconnexion', ['controller' => 'Users', 'action' => 'logout']);

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        $builder->connect('/pages/*', 'Pages::display');

        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * It is NOT recommended to use fallback routes after your initial prototyping phase!
         * See https://book.cakephp.org/5/en/development/routing.html#fallbacks-method for more information
         */
        $builder->fallbacks();
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
