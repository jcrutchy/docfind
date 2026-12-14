<?php
declare(strict_types=1);
namespace DocFind\Extractors\xlsx;
final class WorksheetSection {
    public function __construct(
        public string $location,
        public int $sortOrder,
        public string $text
    ) {}
}
