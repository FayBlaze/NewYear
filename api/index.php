<?php

if (isset($_GET['cekphp'])) {
    echo 'PHP: ' . PHP_VERSION;
    exit;
}

require __DIR__ . '/../public/index.php';