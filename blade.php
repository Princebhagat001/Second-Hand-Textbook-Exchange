<?php

use eftec\bladeone\BladeOne;

require_once __DIR__ . '/vendor/autoload.php';

$blade = new BladeOne(__DIR__ . '/views', __DIR__ . '/cache', BladeOne::MODE_AUTO);
$blade->share('signedIn', isset($_SESSION['user_id']));
$blade->share('token', $_SESSION['token'] ?? null);
