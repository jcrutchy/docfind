<?php
declare(strict_types=1);
namespace DocFind;
use PDO;
final class SearchRepository {
 public function __construct(private PDO $db) {}
 public function search(string $query,int $limit=25): array {
  $sql="SELECT snippet(sections_fts,0,'<b>','</b>','...',10) snippet,s.location,d.filename,d.path FROM sections_fts JOIN sections s ON s.id=sections_fts.section_id JOIN documents d ON d.id=s.document_id WHERE sections_fts MATCH ? LIMIT ?";
  $st=$this->db->prepare($sql);$st->execute([$query,$limit]);
  return $st->fetchAll(PDO::FETCH_ASSOC);
 }
}
