<?php

return [

    'name' => 'Blackburn Business Academy',

    'url' => rtrim((string)(getenv('APP_URL') ?: 'http://localhost/Blackburn-Business-Academy'), '/'),

    'timezone' => (string)(getenv('APP_TIMEZONE') ?: 'Africa/Nairobi'),

    'environment' => (string)(getenv('APP_ENV') ?: 'development'),

    'debug' => filter_var((string)(getenv('APP_DEBUG') ?: 'true'), FILTER_VALIDATE_BOOLEAN),

];