<?php

declare(strict_types=1);

define('DOCFIND_ROOT','/mnt/www/docfind');
define('DOCFIND_DATA','/mnt/onedrive');

require DOCFIND_ROOT . '/config.php';

spl_autoload_register(function (string $class): void {

    static $map = null;

    if ($map === null) {

        $map = [];

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                __DIR__ . '/src'
            )
        );

        foreach ($iterator as $file) {

            if (!$file->isFile()) {
                continue;
            }

            if ($file->getExtension() !== 'php') {
                continue;
            }

            $map[$file->getBasename('.php')] =
                $file->getPathname();
        }
    }

    $shortName = substr(
        $class,
        strrpos($class, '\\') + 1
    );

    if (isset($map[$shortName])) {
        echo "[AUTOLOAD] $class\n";
        require_once $map[$shortName];
    }
});