#!/usr/bin/env php
<?php
declare(strict_types=1);
namespace DocFind;
require_once __DIR__ . '/bootstrap.php';
use DocFind\CommandRouter;
$router = new CommandRouter();
exit($router->run($argv));