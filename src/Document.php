<?php
declare(strict_types=1);
namespace DocFind;
final class Document {
 public function __construct(public ?int $id, public string $path, public string $filename, public string $type) {}
}
