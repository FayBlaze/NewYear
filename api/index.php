<?php

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        $msg = "FATAL [{$error['type']}]: {$error['message']} in {$error['file']}:{$error['line']}\n";
        error_log($msg);
        if (! headers_sent()) {
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo $msg;
    }
});

try {
    require __DIR__ . '/../public/index.php';
} catch (Throwable $e) {
    $msg = 'UNCAUGHT ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . "\n";
    error_log($msg);
    if (! headers_sent()) {
        header('Content-Type: text/plain; charset=utf-8');
        http_response_code(500);
    }
    echo $msg;
}

// require __DIR__ . '/../public/index.php';