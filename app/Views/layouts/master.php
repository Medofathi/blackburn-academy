<?php

require VIEW_PATH . '/layouts/header.php';

require VIEW_PATH . '/layouts/navbar.php';

if (isset($viewFile) && file_exists($viewFile)) {

    require $viewFile;

} else {

    require VIEW_PATH . '/errors/404.php';

}

require VIEW_PATH . '/layouts/footer.php';

require VIEW_PATH . '/layouts/scripts.php';