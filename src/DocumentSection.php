<?php
declare(strict_types=1);
namespace DocFind;
final class DocumentSection {
 public function __construct(public string $location, public int $sortOrder, public string $content) {}
}
