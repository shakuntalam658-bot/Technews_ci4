<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('articles', 'ArticleController::index');
$routes->get('add-article', 'ArticleController::add');
$routes->post('save-article', 'ArticleController::save');
$routes->get('edit-article/(:num)', 'ArticleController::edit/$1');
$routes->post('update-article/(:num)', 'ArticleController::update/$1');
$routes->get('delete-article/(:num)', 'ArticleController::delete/$1');
$routes->get('signup', 'AuthController::signup');
$routes->post('register', 'AuthController::register');
$routes->get('login', 'AuthController::login');
$routes->post('authenticate', 'AuthController::authenticate');
$routes->get('dashboard', 'AuthController::dashboard');
$routes->get('logout', 'AuthController::logout');
$routes->get('category/(:segment)', 'ArticleController::category/$1');
