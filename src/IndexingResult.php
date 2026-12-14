<?php
declare(strict_types=1);
namespace DocFind;
final class IndexingResult {
    public function __construct(
        public int $filesDiscovered = 0,
        public int $filesIndexed = 0,
        public int $filesFailed = 0
    ) {}
}
