<?php
declare(strict_types=1);
namespace DocFind\Extractors\txt;
final class ExtractionResult {
    public function __construct(public array $sections) {}
}
