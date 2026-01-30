<?php
declare(strict_types=1);

// set path ke root project
define('ENVIRONMENT', 'testing');
define('BASEPATH', __DIR__ . '/../system/');
define('APPPATH', __DIR__ . '/../application/');
define('FCPATH', __DIR__ . '/../');

// include index CI supaya CI bisa keboot
require FCPATH . 'index.php';
