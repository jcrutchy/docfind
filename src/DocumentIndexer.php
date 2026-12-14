<?php

declare(strict_types=1);

namespace DocFind;

final class DocumentIndexer
{
    public function __construct(
        private ExtractorRegistry $registry,
        private DocumentRepository $documentRepository,
        private SectionRepository $sectionRepository
    ) {
    }

    public function indexFile(string $file): int
    {
        $extractor = $this->registry->getForFile(
            $file
        );

        $result = $extractor->extract(
            $file
        );

        $documentId = $this->documentRepository->upsert(
            $file,
            basename($file),
            pathinfo($file, PATHINFO_EXTENSION)
        );

        $this->sectionRepository->replaceSections(
            $documentId,
            $result->sections
        );

        return $documentId;
    }
}