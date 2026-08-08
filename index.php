<?php

/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Root Entry Point
 * ---------------------------------------------------------------
 * This file forwards all requests to the real front controller
 * at public/index.php. This is needed for XAMPP sub-directory
 * installs where the project lives at:
 *   localhost/Blackburn-Business-Academy/
 * ---------------------------------------------------------------
 */

// Forward to the real front controller
require __DIR__ . '/public/index.php';
