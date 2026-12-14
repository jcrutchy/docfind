<?php
declare(strict_types=1);
namespace DocFind;
use PDO;
final class SchemaManager {
    public static function create(PDO $pdo): void {
        $pdo->exec("CREATE TABLE IF NOT EXISTS schema_version(version INTEGER NOT NULL, applied_at TEXT NOT NULL)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS documents(id INTEGER PRIMARY KEY,path TEXT UNIQUE,filename TEXT,type TEXT,filesize INTEGER,modified INTEGER,sha1 TEXT,indexed_at INTEGER)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS sections(id INTEGER PRIMARY KEY,document_id INTEGER NOT NULL,location TEXT,sort_order INTEGER,content TEXT,FOREIGN KEY(document_id) REFERENCES documents(id) ON DELETE CASCADE)");
        $pdo->exec("CREATE VIRTUAL TABLE IF NOT EXISTS sections_fts USING fts5(content,section_id UNINDEXED)");
        $exists=(int)$pdo->query("SELECT COUNT(*) FROM schema_version")->fetchColumn();
        if($exists===0){
            $stmt=$pdo->prepare("INSERT INTO schema_version(version,applied_at) VALUES(?,datetime('now'))");
            $stmt->execute([SchemaConstants::VERSION]);
        }
    }
    public static function verify(PDO $pdo): bool {
        $tables=["schema_version","documents","sections","sections_fts"];
        foreach($tables as $t){
            $stmt=$pdo->prepare("SELECT COUNT(*) FROM sqlite_master WHERE name=?");
            $stmt->execute([$t]);
            if((int)$stmt->fetchColumn()!==1){ throw new RuntimeException("Missing table: ".$t); }
        }
        return true;
    }
    public static function getVersion(PDO $pdo): int {
        return (int)$pdo->query("SELECT version FROM schema_version ORDER BY rowid DESC LIMIT 1")->fetchColumn();
    }
}
