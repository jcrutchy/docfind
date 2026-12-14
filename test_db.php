<?php

require_once 'bootstrap.php';

use DocFind\DatabaseProvider;

$config = get_config();

$pdo = DatabaseProvider::connect(
    $config['database']
);

echo "Documents\n";
echo "=========\n";

foreach (
    $pdo->query(
        'select id,filename from documents'
    ) as $row
) {
    print_r($row);
}