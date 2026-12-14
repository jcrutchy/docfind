<?php
declare(strict_types=1);
namespace DocFind;

use PDO;

final class DatabaseProvider {
    public static function connect(string $databaseFile): PDO {
        $pdo=new PDO("sqlite:".$databaseFile);
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $pdo->exec("PRAGMA foreign_keys=ON");
        $pdo->exec("PRAGMA journal_mode=WAL");
        return $pdo;
    }
}
