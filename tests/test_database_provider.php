<?php
require_once __DIR__."/../src/DatabaseProvider.php";
$db=DatabaseProvider::connect(':memory:');
echo ($db instanceof PDO)?'PASS\n':'FAIL\n';
