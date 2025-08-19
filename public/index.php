<?php

// Load configuration
$config = require_once '../config/app.php';

// Load Router
require_once '../app/core/Router.php';

// Initialize Router
$router = new Router();

// Define routes
$router->add('/', 'home.php');
$router->add('/categories', 'categories.php');
$router->add('/vendors', 'vendors.php');
$router->add('/about', 'about.php');

// Get current URI
$uri = $_SERVER['REQUEST_URI'];
$base_path = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
$uri = str_replace($base_path, '', $uri);

// Route to correct view
$view = $router->route($uri);

// Include header
require_once '../app/views/partials/header.php';

// Include main content
require_once '../app/views/' . $view;

// Include footer
require_once '../app/views/partials/footer.php';
