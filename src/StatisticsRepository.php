<?php
declare(strict_types=1);
namespace DocFind;
final class StatisticsRepository {
 public function __construct(private PDO $db) {}
 public function documentCount(): int { return (int)$this->db->query('SELECT COUNT(*) FROM documents')->fetchColumn(); }
}
