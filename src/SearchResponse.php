<?php
declare(strict_types=1);
namespace DocFind;
final class SearchResponse {
    public function __construct(public array $results, public int $totalResults) {}
}
