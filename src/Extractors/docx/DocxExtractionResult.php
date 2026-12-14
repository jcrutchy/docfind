<?php
declare(strict_types=1);
namespace DocFind\Extractors\docx;
final class DocxExtractionResult {
    public function __construct(public array $sections) {}
}
