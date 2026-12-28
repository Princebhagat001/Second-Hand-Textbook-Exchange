<?php

require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/models/User.php';
require __DIR__ . '/controllers/AuthController.php';
require __DIR__ . '/routes.php';

[$view, $data] = route($_GET['page'] ?? 'landing', $_SERVER['REQUEST_METHOD']);

require __DIR__ . '/blade.php';
echo $blade->run($view, $data);
