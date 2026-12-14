<?php
declare(strict_types=1);
namespace DocFind\Extractors\xlsx;
final class XlsxExtractionResult {
    public function __construct(public array $sections) {}
}
