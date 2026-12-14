<?php
declare(strict_types=1);
namespace DocFind;
final class IndexingService {
    public function __construct(private object $fileDiscovery, private object $documentIndexer) {}

    public function indexDirectory(string $directory, array $extensions=['txt']): IndexingResult {
        $result = new IndexingResult();
        $files = $this->fileDiscovery->find($directory, $extensions);
        $result->filesDiscovered = count($files);

        foreach ($files as $file) {
            try {
                $this->documentIndexer->indexFile($file);
                $result->filesIndexed++;
            } catch (Throwable $e) {
                $result->filesFailed++;
            }
        }
        return $result;
    }
}
