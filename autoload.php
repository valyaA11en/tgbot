<?php

spl_autoload_register(function ($class) {
    $baseDir = __DIR__;
    $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $class);

    $paths = [
        $baseDir . '/core/' . $classPath . '.php',
        $baseDir . '/core/interfaces/' . $classPath . '.php',
        $baseDir . '/core/commands/' . $classPath . '.php',
        $baseDir . '/services/' . $classPath . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
