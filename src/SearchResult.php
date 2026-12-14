<?php
declare(strict_types=1);
namespace DocFind;
final class SearchResult {
    public function __construct(
        public string $document,
        public string $location,
        public string $snippet,
        public float $score=0.0
    ) {}
}
