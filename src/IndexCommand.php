<?php

declare(strict_types=1);

namespace DocFind;

use DocFind\Extractors\txt\TxtExtractor;
use DocFind\Extractors\pdf\PdfExtractor;
use DocFind\Extractors\docx\DocxExtractor;
use DocFind\Extractors\xlsx\XlsxExtractor;
use PDO;

final class IndexCommand
{
    public function execute(array $argv): int
    {
        $directory = $argv[2] ?? null;

        if ($directory === null) {
            ConsoleFormatter::line(
                'Directory argument missing.'
            );

            return 1;
        }

        ConsoleFormatter::heading(
            'Document Indexing'
        );

        ConsoleFormatter::line(
            'Scanning: ' . $directory
        );

        ConsoleFormatter::line('');

        try {

            $config = get_config();

            $pdo = DatabaseProvider::connect(
                $config['database']
            );

            SchemaManager::create($pdo);

            $documentRepository =
                new DocumentRepository($pdo);

            $sectionRepository =
                new SectionRepository($pdo);

            $registry = new ExtractorRegistry();

            $registry->register(
                'txt',
                new TxtExtractor()
            );

            $registry->register(
                'pdf',
                new PdfExtractor()
            );

            $registry->register(
                'docx',
                new DocxExtractor()
            );

            $registry->register(
                'xlsx',
                new XlsxExtractor()
            );

            $documentIndexer =
                new DocumentIndexer(
                    $registry,
                    $documentRepository,
                    $sectionRepository
                );

            $indexingService =
                new IndexingService(
                    new FileDiscovery(),
                    $documentIndexer
                );

            $result =
                $indexingService->indexDirectory(
                    $directory,
                    $registry->supportedExtensions()
                );

            ConsoleFormatter::line(
                'Files discovered: ' .
                $result->filesDiscovered
            );

            ConsoleFormatter::line(
                'Files indexed:    ' .
                $result->filesIndexed
            );

            ConsoleFormatter::line(
                'Files failed:     ' .
                $result->filesFailed
            );

            return 0;

        } catch (\Throwable $e) {

            ConsoleFormatter::line(
                'ERROR: ' .
                $e->getMessage()
            );

            ConsoleFormatter::line(
                'ERROR CLASS: ' .
                get_class($e)
            );

            return 1;
        }
    }
}