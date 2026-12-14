<?php
require_once __DIR__."/../src/DatabaseProvider.php";
require_once __DIR__."/../src/SchemaManager.php";
$db=DatabaseProvider::connect(':memory:');
SchemaManager::create($db);
echo SchemaManager::getVersion($db)===1?'PASS\n':'FAIL\n';
