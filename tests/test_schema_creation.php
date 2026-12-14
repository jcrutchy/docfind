<?php
require_once __DIR__."/../src/DatabaseProvider.php";
require_once __DIR__."/../src/SchemaManager.php";
$db=DatabaseProvider::connect(':memory:');
SchemaManager::create($db);
echo 'PASS\n';
