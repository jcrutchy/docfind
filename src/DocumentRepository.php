<?php
declare(strict_types=1);
namespace DocFind;
use PDO;
final class DocumentRepository {
 public function __construct(private PDO $db) {}
 public function upsert(string $path,string $filename,string $type): int {
  $s=$this->db->prepare("INSERT OR REPLACE INTO documents(path,filename,type,indexed_at) VALUES(?,?,?,strftime('%s','now'))");
  $s->execute([$path,$filename,$type]);
  return (int)$this->db->query("SELECT id FROM documents WHERE path=".$this->db->quote($path))->fetchColumn();
 }
 public function findByPath(string $path): ?array {
  $s=$this->db->prepare('SELECT * FROM documents WHERE path=?');$s->execute([$path]);
  return $s->fetch(PDO::FETCH_ASSOC) ?: null;
 }
 public function delete(int $id): void {
  $s=$this->db->prepare('DELETE FROM documents WHERE id=?');$s->execute([$id]);
 }
}
