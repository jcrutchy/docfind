<?php
declare(strict_types=1);
namespace DocFind;
use PDO;
final class SectionRepository {
 public function __construct(private PDO $db) {}
 public function replaceSections(int $documentId,array $sections): void {
  $this->db->prepare('DELETE FROM sections WHERE document_id=?')->execute([$documentId]);
  foreach($sections as $section){
   $s=$this->db->prepare('INSERT INTO sections(document_id,location,sort_order,content) VALUES(?,?,?,?)');
   $s->execute([$documentId,$section->location,$section->sortOrder,$section->content]);
   $id=(int)$this->db->lastInsertId();
   $f=$this->db->prepare('INSERT INTO sections_fts(content,section_id) VALUES(?,?)');
   $f->execute([$section->content,$id]);
  }
 }
}
