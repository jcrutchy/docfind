<?php
declare(strict_types=1);
namespace DocFind\Extractors\docx;
final class DocxSection {
    public function __construct(
        public string $location,
        public int $sortOrder,
        public string $text
    ) {}
}
