<?php
declare(strict_types=1);
namespace DocFind\Extractors\pdf;
final class PdfExtractionResult {
    public function __construct(public array $pages) {}
}
