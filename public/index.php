<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Blackburn Business Academy
|--------------------------------------------------------------------------
|
| Front Controller
|
*/

define('BASE_PATH', dirname(__DIR__));

define('PUBLIC_PATH', __DIR__);

require BASE_PATH . '/app/autoload.php';

use App\Core\Application;
use App\Core\Session;

/*
|--------------------------------------------------------------------------
| Start Session
|--------------------------------------------------------------------------
*/

Session::start();

/*
|--------------------------------------------------------------------------
| Load Configuration
|--------------------------------------------------------------------------
*/

$config = require BASE_PATH . '/config/app.php';

/*
|--------------------------------------------------------------------------
| Create Application
|--------------------------------------------------------------------------
*/

$app = new Application();

/*
|--------------------------------------------------------------------------
| Load Routes
|--------------------------------------------------------------------------
*/

require BASE_PATH . '/routes/web.php';

require BASE_PATH . '/routes/auth.php';

require BASE_PATH . '/routes/student.php';

require BASE_PATH . '/routes/instructor.php';

require BASE_PATH . '/routes/admin.php';

/*
|--------------------------------------------------------------------------
| Run Application
|--------------------------------------------------------------------------
*/

$app->run();