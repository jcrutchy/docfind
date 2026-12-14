<?php
declare(strict_types=1);
namespace DocFind\Extractors\pdf;
final class PdfPage {
    public function __construct(
        public int $pageNumber,
        public string $text
    ) {}
}
